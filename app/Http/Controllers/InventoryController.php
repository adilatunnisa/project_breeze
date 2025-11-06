<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Tampilkan daftar inventory.
     */
    public function index()
    {
        $inventories = Inventory::all();
        return view('inventories.index', compact('inventories'));
    }

    /**
     * Tampilkan form tambah barang.
     */
    public function create()
    {
        return view('inventories.create');
    }

    /**
     * Simpan data barang baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|max:50',
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
            'status' => 'required|string|max:50',
            'lokasi_barang' => 'nullable|string|max:100',
        ]);

        Inventory::create($request->all());

        return redirect()->route('inventories.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit.
     */
    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', compact('inventory'));
    }

    /**
     * Update data barang.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'kode_barang' => 'required|string|max:50',
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
            'status' => 'required|string|max:50',
            'lokasi_barang' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $inventory->update($request->all());

        return redirect()->route('inventories.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Hapus barang.
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Barang berhasil dihapus!');
    }
}
