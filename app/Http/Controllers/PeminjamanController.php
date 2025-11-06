<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::all();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('peminjaman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required|string',
            'role' => 'required|string',
            'barang_id' => 'required|string',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'added_by' => 'nullable|string',
        ]);

        Peminjaman::create([
            'peminjam_id' => $request->peminjam_id,
            'role' => $request->role,
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keterangan' => $request->keterangan,
            'added_by' => $request->added_by,
        ]);

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'peminjam_id' => 'required|string',
            'role' => 'required|string',
            'barang_id' => 'required|string',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'added_by' => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'peminjam_id' => $request->peminjam_id,
            'role' => $request->role,
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keterangan' => $request->keterangan,
            'added_by' => $request->added_by,
        ]);

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
