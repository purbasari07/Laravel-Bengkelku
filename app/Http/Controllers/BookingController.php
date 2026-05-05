<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $query = Booking::with(['user', 'vehicle', 'mechanic', 'transaction']);

        if (auth()->user()->role === 'customer') {
            $query->where('user_id', auth()->id())
                  ->where('status', '!=', 'pending');
        } elseif (auth()->user()->role === 'mekanik') {
            $query->where('mechanic_id', auth()->id());
        }

        $data = $query->orderBy('created_at', 'desc')->get();
        $mechanics = User::where('role', 'mekanik')->get(); // Add this
        return view('booking.index', compact('data', 'mechanics'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->get();
        $vehicles = Vehicle::with('customer')->get();
        $mechanics = User::where('role', 'mekanik')->get();
        $services = Service::all();

        $customer = null;
        if (auth()->user()->role === 'customer') {
            $customer = Customer::where('user_id', auth()->id())->first();
        }

        return view('booking.create', compact('customers', 'vehicles', 'mechanics', 'customer', 'services'));
    }

    public function store(Request $request)
    {
        $rules = [
            'vehicle_id'   => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ];

        if (auth()->user()->role === 'customer') {
            $checkCustomer = Customer::where('user_id', auth()->id())->first();
            if (!$checkCustomer || !$checkCustomer->no_hp) {
                $rules['no_hp'] = 'required|string|min:10|max:15';
            }
        }

        $request->validate($rules);

        $data = $request->all();
        
        if (auth()->user()->role === 'customer') {
            $data['user_id'] = auth()->id();
            $data['status'] = 'pending';
            $data['type']   = 'online';

            $customer = Customer::where('user_id', auth()->id())->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => auth()->id(),
                    'nama' => auth()->user()->name,
                    'no_hp' => $request->no_hp
                ]);
            } elseif ($request->filled('no_hp')) {
                $customer->update(['no_hp' => $request->no_hp]);
            }
        } elseif (auth()->user()->role === 'mekanik') {
            $data['type'] = 'walk-in';
            $data['status'] = 'dikerjakan'; // Langsung dikerjakan jika walk-in
            $data['mechanic_id'] = auth()->id();
        }

        $booking = Booking::create($data);

        // Sync services if provided
        if ($request->has('services')) {
            $services = Service::find($request->services);
            $syncData = [];
            foreach ($services as $svc) {
                $syncData[$svc->id] = ['price' => $svc->price];
            }
            $booking->services()->sync($syncData);
        }

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat');
    }

    public function offlineCreate()
    {
        $mechanics = User::where('role', 'mekanik')->get();
        $services = Service::all();
        $customers = User::where('role', 'customer')->with('customer')->get();
        
        // Pass current mechanic if logged in as mechanic
        $currentMechanicId = auth()->user()->role === 'mekanik' ? auth()->id() : null;

        return view('booking.offline', compact('mechanics', 'services', 'customers', 'currentMechanicId'));
    }

    public function offlineStore(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'no_hp' => 'required',
            'vehicle_brand' => 'required',
            'license_plate' => 'required',
            'mechanic_id' => 'required',
            'services' => 'required|array',
        ]);

        // 1. Handle User & Customer
        $user = User::where('email', $request->no_hp . '@bengkelku.id')->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->customer_name,
                'email' => $request->no_hp . '@bengkelku.id',
                'password' => bcrypt('bengkelku123'),
                'role' => 'customer'
            ]);
        }

        $customer = Customer::updateOrCreate(
            ['user_id' => $user->id],
            ['nama' => $request->customer_name, 'no_hp' => $request->no_hp, 'alamat' => $request->alamat ?? '']
        );

        // 2. Handle Vehicle
        $vehicle = Vehicle::updateOrCreate(
            ['license_plate' => $request->license_plate],
            [
                'customer_id' => $customer->id,
                'brand' => $request->vehicle_brand,
                'model' => $request->vehicle_model ?? '',
                'year' => $request->vehicle_year ?? date('Y')
            ]
        );

        // 3. Create Booking
        $booking = Booking::create([
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'mechanic_id' => $request->mechanic_id,
            'booking_date' => date('Y-m-d'),
            'booking_time' => date('H:i'),
            'status' => 'dikerjakan',
            'type' => 'walk-in',
            'complaint' => $request->complaint
        ]);

        // 4. Sync Services
        $services = Service::find($request->services);
        $syncData = [];
        foreach ($services as $svc) {
            $syncData[$svc->id] = ['price' => $svc->price];
        }
        $booking->services()->sync($syncData);

        return redirect()->route('booking.index')->with('success', 'Booking Offline berhasil dibuat');
    }

    public function show($id)
    {
        $booking = Booking::with(['user.customer', 'vehicle', 'mechanic', 'services'])->findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('booking.show', compact('booking'));
    }

    public function edit($id)
    {
        $booking = Booking::with('services')->findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        $customers = User::where('role', 'customer')->get();
        $vehicles = Vehicle::all();
        $mechanics = User::where('role', 'mekanik')->get();
        $services = Service::all();

        return view('booking.edit', compact('booking', 'customers', 'vehicles', 'mechanics', 'services'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Only Kasir can update full details now
        if (auth()->user()->role === 'kasir') {
            $booking->update($request->all());
            
            if ($request->has('services')) {
                $services = Service::find($request->services);
                $syncData = [];
                foreach ($services as $svc) {
                    $syncData[$svc->id] = ['price' => $svc->price];
                }
                $booking->services()->sync($syncData);
            }
        }

        return redirect()->route('booking.index')->with('success', 'Booking berhasil diupdate');
    }

    public function assignMechanic(Request $request, $id)
    {
        $request->validate(['mechanic_id' => 'required|exists:users,id']);
        
        $booking = Booking::findOrFail($id);
        $booking->update([
            'mechanic_id' => $request->mechanic_id,
            'status' => 'dikerjakan' // Langsung dikerjakan
        ]);

        return redirect()->back()->with('success', 'Mekanik berhasil ditugaskan dan status diperbarui menjadi dikerjakan');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        if (auth()->user()->role === 'customer' && $booking->user_id !== auth()->id()) {
            abort(403);
        }
        $booking->delete();
        return redirect()->route('booking.index')->with('success', 'Booking berhasil dihapus');
    }
}