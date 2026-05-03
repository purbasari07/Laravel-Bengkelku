<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Carousel;
use App\Models\SparepartPurchase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CLEAR DATA
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Service::truncate();
        Sparepart::truncate();
        Customer::truncate();
        Vehicle::truncate();
        Booking::truncate();
        Transaction::truncate();
        Payment::truncate();
        Carousel::truncate();
        SparepartPurchase::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. USERS
        $users = [
            ['name' => 'Admin Bengkel', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['name' => 'Owner Bengkel', 'email' => 'owner@gmail.com', 'role' => 'owner'],
            ['name' => 'Kasir Bengkel', 'email' => 'kasir@gmail.com', 'role' => 'kasir'],
            ['name' => 'Mekanik Handal', 'email' => 'mekanik@gmail.com', 'role' => 'mekanik'],
            ['name' => 'Budi Customer', 'email' => 'budi@gmail.com', 'role' => 'customer'],
            ['name' => 'Siti Customer', 'email' => 'siti@gmail.com', 'role' => 'customer'],
        ];

        foreach ($users as $u) {
            $user = User::create([
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('12345678'),
                'role' => $u['role'],
                'email_verified_at' => now(),
            ]);

            if ($u['role'] === 'customer') {
                Customer::create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'no_hp' => '0812345678' . rand(0,9),
                ]);
            }
        }

        // 3. SERVICES
        $services = [
            ['name' => 'Ganti Oli & Filter', 'price' => 450000, 'description' => 'Penggantian oli mesin Shell Helix dan filter oli original.'],
            ['name' => 'Tune Up / Service Ringan', 'price' => 350000, 'description' => 'Pembersihan throttle body, cek busi, dan pembersihan filter udara.'],
            ['name' => 'Service Besar (Major)', 'price' => 1200000, 'description' => 'Pengecekan menyeluruh sistem mesin, transmisi, dan kaki-kaki.'],
            ['name' => 'Spooring & Balancing', 'price' => 250000, 'description' => 'Penyelarasan sudut roda dan keseimbangan putaran ban.'],
            ['name' => 'Service AC Ringan', 'price' => 300000, 'description' => 'Pembersihan filter kabin dan pengisian freon.'],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }

        // 4. SPAREPARTS
        $spareparts = [
            ['name' => 'Oli Shell Helix Ultra 5W-40', 'brand' => 'Shell', 'stock' => 20, 'price' => 150000],
            ['name' => 'Filter Oli Toyota Avanza', 'brand' => 'Toyota', 'stock' => 15, 'price' => 45000],
            ['name' => 'Ban Bridgestone Ecopia 185/65 R15', 'brand' => 'Bridgestone', 'stock' => 8, 'price' => 850000],
            ['name' => 'Kampas Rem Depan Honda Jazz', 'brand' => 'Bendix', 'stock' => 10, 'price' => 450000],
            ['name' => 'Aki GS Astra Maintenance Free', 'brand' => 'GS Astra', 'stock' => 5, 'price' => 950000],
        ];

        foreach ($spareparts as $sp) {
            $sparepart = Sparepart::create($sp);
            
            // Record initial purchase
            SparepartPurchase::create([
                'sparepart_id' => $sparepart->id,
                'purchase_date' => now()->subDays(rand(1, 30)),
                'purchase_price' => $sparepart->price * 0.8, // assume 20% margin
                'quantity' => $sparepart->stock,
                'notes' => 'Stok awal sistem',
            ]);
        }

        // 5. VEHICLES
        $budi = User::where('email', 'budi@gmail.com')->first();
        $siti = User::where('email', 'siti@gmail.com')->first();

        Vehicle::create([
            'customer_id' => $budi->customer->id,
            'brand' => 'Toyota',
            'model' => 'Avanza G',
            'year' => 2021,
            'license_plate' => 'B 1234 ABC',
            'color' => 'Silver Metallic',
        ]);

        Vehicle::create([
            'customer_id' => $siti->customer->id,
            'brand' => 'Honda',
            'model' => 'Civic Turbo',
            'year' => 2022,
            'license_plate' => 'B 5678 XYZ',
            'color' => 'Rallye Red',
        ]);

        // 6. CAROUSELS
        Carousel::create([
            'image' => 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=1600&q=80',
            'title' => 'Service Mobil Terpercaya',
            'description' => 'Solusi perawatan mobil modern dengan teknisi ahli dan peralatan canggih.',
            'is_active' => true,
            'order' => 1,
        ]);

        Carousel::create([
            'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1600&q=80',
            'title' => 'Promo Service Berkala!',
            'description' => 'Diskon service 20% untuk semua jenis mobil bulan ini.',
            'is_active' => true,
            'order' => 2,
        ]);

        // 7. HISTORICAL DATA (Bookings & Transactions)
        $mekanik = User::where('role', 'mekanik')->first();
        $kasir = User::where('role', 'kasir')->first();
        $v1 = Vehicle::first();
        $v2 = Vehicle::latest()->first();

        // Booking 1: Selesai & Terbayar
        $b1 = Booking::create([
            'user_id' => $budi->id,
            'vehicle_id' => $v1->id,
            'mechanic_id' => $mekanik->id,
            'type' => 'online',
            'booking_date' => now()->subDays(5),
            'booking_time' => '09:00',
            'status' => 'selesai',
            'complaint' => 'Ganti oli dan cek rem.',
        ]);
        $b1->services()->attach(Service::where('name', 'LIKE', '%Oli%')->first()->id);
        $b1->services()->attach(Service::where('name', 'LIKE', '%Tune Up%')->first()->id);

        $t1 = Transaction::create([
            'booking_id' => $b1->id,
            'user_id' => $kasir->id,
            'total_service' => 800000,
            'total_sparepart' => 645000, // 4L oli @150k + filter @45k
            'grand_total' => 1445000,
            'created_at' => now()->subDays(5),
        ]);
        $t1->spareparts()->attach(Sparepart::where('name', 'LIKE', '%Oli%')->first()->id, [
            'qty' => 4, 'price' => 150000, 'subtotal' => 600000
        ]);
        $t1->spareparts()->attach(Sparepart::where('name', 'LIKE', '%Filter%')->first()->id, [
            'qty' => 1, 'price' => 45000, 'subtotal' => 45000
        ]);

        Payment::create([
            'transaction_id' => $t1->id,
            'amount_paid' => 1445000,
            'payment_method' => 'cash',
            'payment_date' => now()->subDays(5),
            'payment_status' => 'paid',
        ]);

        // Booking 2: Dikerjakan
        Booking::create([
            'user_id' => $siti->id,
            'vehicle_id' => $v2->id,
            'mechanic_id' => $mekanik->id,
            'type' => 'walk-in',
            'booking_date' => now(),
            'booking_time' => '10:00',
            'status' => 'dikerjakan',
            'complaint' => 'AC tidak dingin.',
        ]);
    }
}
