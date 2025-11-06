<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * ✅ Tampilkan semua data student
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * ✅ Form tambah data student
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * ✅ Simpan data baru student
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn'          => 'required|unique:students,nisn',
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'jurusan'       => 'required|string|max:100',
            'angkatan'      => 'required|integer',
            'no_hp'         => 'required|string|max:20',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Data student berhasil ditambahkan!');
    }

    /**
     * ✅ Form edit data student
     */
    public function edit(int $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    /**
     * ✅ Update data student
     */
    public function update(Request $request, int $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nisn'          => 'required|unique:students,nisn,' . $student->id,
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'jurusan'       => 'required|string|max:100',
            'angkatan'      => 'required|integer',
            'no_hp'         => 'required|string|max:20',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Data student berhasil diupdate!');
    }

    /**
     * ✅ Hapus data student
     */
    public function destroy(int $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Data student berhasil dihapus!');
    }

    /**
     * ✅ Detail data student
     */
    public function show(int $id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }
}
