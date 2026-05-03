<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $data = Sparepart::all();
        return view('sparepart.index', compact('data'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('sparepart.create');
    }

    /**
     * Store data
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
            'purchase_price' => 'required_if:stock,>0|integer|min:0',
            'purchase_date' => 'required_if:stock,>0|date',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function() use ($request) {
            $sparepart = Sparepart::create([
                'name' => $request->name,
                'brand' => $request->brand,
                'stock' => $request->stock,
                'price' => $request->price,
            ]);

            if ($request->stock > 0) {
                \App\Models\SparepartPurchase::create([
                    'sparepart_id' => $sparepart->id,
                    'purchase_date' => $request->purchase_date ?? date('Y-m-d'),
                    'purchase_price' => $request->purchase_price ?? 0,
                    'quantity' => $request->stock,
                    'notes' => 'Stok awal saat pendaftaran barang',
                ]);
            }
        });

        return redirect()->route('sparepart.index')
            ->with('success', 'Sparepart berhasil ditambahkan');
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        return view('sparepart.edit', compact('sparepart'));
    }

    /**
     * Update data
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        $sparepart = Sparepart::findOrFail($id);

        $sparepart->update([
            'name' => $request->name,
            'brand' => $request->brand,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('sparepart.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Delete data
     */
    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return redirect()->route('sparepart.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * Add stock and record purchase
     */
    public function addStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|integer',
            'purchase_date' => 'required|date',
        ]);

        $sparepart = Sparepart::findOrFail($id);

        \Illuminate\Support\Facades\DB::transaction(function() use ($request, $sparepart) {
            // Update stock
            $sparepart->increment('stock', $request->quantity);

            // Record purchase
            \App\Models\SparepartPurchase::create([
                'sparepart_id' => $sparepart->id,
                'purchase_date' => $request->purchase_date,
                'purchase_price' => $request->purchase_price,
                'quantity' => $request->quantity,
                'supplier' => $request->supplier,
                'notes' => $request->notes,
            ]);
        });

        return redirect()->back()->with('success', 'Stok berhasil ditambahkan dan tercatat di riwayat pembelian');
    }
}