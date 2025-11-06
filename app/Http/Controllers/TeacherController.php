<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    // Form tambah data
    public function create()
    {
        return view('teachers.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:teachers',
            'nama_lengkap' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:teachers',
            'alamat' => 'required',
        ]);

        Teacher::create($request->all());
        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Form edit data
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    // Update data
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'nip' => 'required|unique:teachers,nip,' . $teacher->id,
            'nama_lengkap' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'alamat' => 'required',
        ]);

        $teacher->update($request->all());
        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    // Hapus data
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus!');
    }
}
