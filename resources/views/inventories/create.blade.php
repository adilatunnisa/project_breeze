<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body {
            background-color: #eef2ff;
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-container { display: flex; min-height: 90vh; gap: 20px; margin-top: 20px; }
        .sidebar {
            width: 250px; background: linear-gradient(160deg, #7c3aed, #6d28d9); color: white;
            border-radius: 16px; padding: 25px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .sidebar h2 { text-align: center; margin-bottom: 35px; font-size: 1.7rem; font-weight: 700; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin: 12px 0; }
        .sidebar ul li a {
            display: flex; align-items: center; gap: 10px; color: white;
            text-decoration: none; padding: 10px 15px; border-radius: 10px;
            transition: all 0.3s ease; font-weight: 500;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active {
            background-color: rgba(255, 255, 255, 0.2); transform: translateX(5px);
        }
        .main-content {
            flex: 1; background: #ffffff; border-radius: 20px; padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .inventory-form-container {
            background: #ffffff; border-radius: 12px; padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            font-family: 'Poppins', sans-serif; max-width: 800px; margin: 0 auto;
        }
        .inventory-form-container h2 {
            color: #4c1d95; font-size: 22px; margin-bottom: 25px; font-weight: 600; text-align: center;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #374151; font-weight: 500; }
        .form-control, textarea, select {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;
            font-size: 15px; outline: none; transition: border 0.3s ease;
        }
        .form-control:focus, textarea:focus, select:focus { border-color: #7c3aed; }
        textarea { resize: none; height: 100px; }
        .form-check { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .form-check input { transform: scale(1.2); accent-color: #7c3aed; }
        .form-check label { color: #4b5563; font-weight: 500; }
        .btn-submit {
            background-color: #7c3aed; color: white; padding: 10px 20px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: 500; transition: background 0.3s;
        }
        .btn-submit:hover { background-color: #6d28d9; }
        .btn-cancel {
            background-color: #9ca3af; color: white; padding: 10px 20px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: 500; transition: background 0.3s;
            text-decoration: none; margin-left: 10px;
        }
        .btn-cancel:hover { background-color: #6b7280; }
        @media (max-width: 768px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; text-align: center; }
            .inventory-form-container { padding: 20px; }
        }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <h2>CoreAD</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a></li>
                    <li><a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}" class="active"><i class="fas fa-boxes"></i> Inventory</a></li>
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

            <!-- Main Content -->
            <div class="main-content">
                <div class="inventory-form-container">
                    <h2>📝 Tambah Barang</h2>
                    <form action="{{ route('inventories.store') }}" method="POST">
                        @csrf
                        <!-- Kode Barang -->
                        <div class="form-group">
                            <label for="kode_barang">Kode Barang</label>
                            <input type="text" id="kode_barang" name="kode_barang" class="form-control" required autofocus>
                            <small style="color:#6b7280;">Kamu bisa scan barcode langsung di kolom ini.</small>
                        </div>

                        <!-- Nama Barang -->
                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control" required>
                        </div>

                        <!-- Kategori Barang -->
                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Perabotan">Perabotan</option>
                                <option value="Alat Tulis">Alat Tulis</option>
                                <option value="Perlengkapan Sekolah">Perlengkapan Sekolah</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Deskripsi -->
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control"></textarea>
                        </div>

                        <!-- Status Barang -->
                        <div class="form-group">
                            <label for="status">Status Barang</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="" selected disabled>-- Pilih Status --</option>
                                <option value="Baru">Baru</option>
                                <option value="Bekas">Bekas</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                            </select>
                        </div>

                        <!-- Lokasi Barang -->
                        <div class="form-group">
                            <label for="lokasi_barang">Lokasi Barang</label>
                            <input type="text" id="lokasi_barang" name="lokasi_barang" class="form-control" required>
                        </div>

                        <!-- Status Aktif -->
                        <div class="form-check">
                            <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label for="is_active">Aktif</label>
                        </div>

                        <!-- Tombol -->
                        <button type="submit" class="btn-submit">💾 Simpan</button>
                        <a href="{{ route('inventories.index') }}" class="btn-cancel">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Script: Fitur scan barcode otomatis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputKode = document.getElementById('kode_barang');
            inputKode.focus();

            // Mencegah submit otomatis setelah barcode scan
            inputKode.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('nama_barang').focus();
                }
            });
        });
    </script>
</x-app-layout>
