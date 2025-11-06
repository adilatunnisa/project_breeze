<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Peminjaman') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { background-color: #eef2ff; font-family: 'Poppins', sans-serif; color: #1f2937; }
        .dashboard-container { display: flex; min-height: 90vh; gap: 20px; margin-top: 20px; }
        .sidebar { width: 250px; background: linear-gradient(160deg, #7c3aed, #6d28d9); color: white; border-radius: 16px; padding: 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .sidebar h2 { text-align: center; margin-bottom: 35px; font-size: 1.7rem; font-weight: 700; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin: 12px 0; }
        .sidebar ul li a { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; padding: 10px 15px; border-radius: 10px; transition: all 0.3s ease; font-weight: 500; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background-color: rgba(255,255,255,0.2); transform: translateX(5px); }

        .main-content { flex: 1; background: #ffffff; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }

        .form-container { background: #ffffff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); max-width: 800px; margin: 0 auto; }
        .form-container h2 { color: #4c1d95; font-size: 22px; margin-bottom: 25px; font-weight: 600; text-align: center; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #374151; font-weight: 500; }
        input, textarea, select { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; outline: none; transition: border 0.3s ease; background: #f5f3ff; }
        input:focus, textarea:focus, select:focus { border-color: #7c3aed; background: #fff; }
        textarea { resize: none; height: 80px; }

        .btn-submit { background-color: #7c3aed; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; transition: background 0.3s; }
        .btn-submit:hover { background-color: #6d28d9; }
        .btn-cancel { background-color: #9ca3af; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; text-decoration: none; margin-left: 10px; }
        .btn-cancel:hover { background-color: #6b7280; }
        @media (max-width: 768px) { .dashboard-container { flex-direction: column; } }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <div class="sidebar">
                <h2>CoreAD</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a></li>
                    <li><a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}"><i class="fas fa-boxes"></i> Inventory</a></li>
                    <li><a href="{{ route('peminjaman.index') }}" class="active"><i class="fas fa-handshake"></i> Peminjaman</a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="{{ url('/') }}"><i class="fas fa-sign-out-alt"></i> Keluar ke Welcome</a></li>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah anda yakin akan keluar?')" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-white/20">
                            <i class="fas fa-lock-open"></i> Logout
                        </button>
                    </form>
                </ul>
            </div>

            <div class="main-content">
                <div class="form-container">
                    <h2>📚 Tambah Data Peminjaman</h2>
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Jenis Peminjam -->
                            <div class="form-group col-span-2">
                                <label>Jenis Peminjam</label>
                                <select name="role" required>
                                    <option value="">-- Pilih Jenis Peminjam --</option>
                                    <option value="Siswa">Siswa</option>
                                    <option value="Guru">Guru</option>
                                    <option value="Staf">Staf</option>
                                </select>
                            </div>

                            <!-- ID Peminjam -->
                            <div class="form-group col-span-2">
                                <label>ID Peminjam</label>
                                <div style="display: flex; gap: 10px;">
                                    <input type="text" name="peminjam_id" id="peminjam_id" placeholder="Masukkan ID peminjam" required>
                                    <button type="button" class="btn-submit" style="padding: 10px 15px;" onclick="cekPeminjam()">Cek</button>
                                </div>
                                <small id="hasilCekPeminjam" class="text-muted"></small>
                            </div>

                            <!-- Barang -->
                            <div class="form-group col-span-2">
                                <label>ID Barang</label>
                                <div style="display: flex; gap: 10px;">
                                    <input type="text" name="barang_id" id="barang_id" placeholder="Masukkan ID barang" required>
                                    <button type="button" class="btn-submit" style="padding: 10px 15px;" onclick="cekBarang()">Cek</button>
                                </div>
                                <small id="hasilCekBarang" class="text-muted"></small>
                            </div>

                            <!-- Tanggal Pinjam -->
                            <div class="form-group">
                                <label>Tanggal Pinjam</label>
                                <input type="datetime-local" name="tanggal_pinjam" required>
                            </div>

                            <!-- Tanggal Kembali -->
                            <div class="form-group">
                                <label>Tanggal Kembali</label>
                                <input type="datetime-local" name="tanggal_kembali" required>
                            </div>

                            <!-- Keterangan -->
                            <div class="form-group col-span-2">
                                <label>Keterangan</label>
                                <textarea name="keterangan" rows="3" placeholder="Tambahkan keterangan tambahan..."></textarea>
                            </div>

                            <!-- Ditambahkan oleh -->
                            <input type="hidden" name="added_by" value="{{ auth()->user()->name }}">
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('peminjaman.index') }}" class="btn-cancel">Kembali</a>
                            <button type="submit" class="btn-submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        function cekPeminjam() {
            let id = document.getElementById('peminjam_id').value;
            document.getElementById('hasilCekPeminjam').innerText = id ? "✅ ID peminjam ditemukan (simulasi)" : "❌ Masukkan ID terlebih dahulu";
        }

        function cekBarang() {
            let id = document.getElementById('barang_id').value;
            document.getElementById('hasilCekBarang').innerText = id ? "✅ Barang tersedia (simulasi)" : "❌ Masukkan ID barang terlebih dahulu";
        }
    </script>
</x-app-layout>
