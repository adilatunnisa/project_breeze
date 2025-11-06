<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Guru') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            background-color: #eef2ff;
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-container {
            display: flex;
            min-height: 90vh;
            gap: 20px;
            margin-top: 20px;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 250px;
            background: linear-gradient(160deg, #7c3aed, #6d28d9);
            color: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 1.7rem;
            font-weight: 700;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 12px 0;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .sidebar form button {
            margin-top: 15px;
            width: 100%;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            background-color: transparent;
            border: none;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        .sidebar form button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* ===== Main Content ===== */
        .main-content {
            flex: 1;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* ===== Form Container ===== */
        .teacher-form-container {
            background: #f6f0ff;
            border-radius: 16px;
            padding: 30px 40px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            max-width: 750px;
            margin: 0 auto;
        }

        .teacher-form-container h2 {
            color: #4c1d95;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #4c1d95;
            font-weight: 600;
            font-size: 15px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 3px solid #d8b4fe;
            border-radius: 10px;
            font-size: 15px;
            color: #1f2937;
            background-color: #faf5ff;
            outline: none;
            transition: 0.3s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #7c3aed;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        textarea {
            resize: none;
            height: 100px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg fill='none' stroke='%237c3aed' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
        }

        .btn-wrapper {
            text-align: center;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: 0.3s ease;
            font-size: 15px;
        }

        .btn-success {
            background: linear-gradient(135deg, #7c3aed, #9f7aea);
            color: white;
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.25);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #6d28d9, #8b5cf6);
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
            margin-left: 10px;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
            transform: scale(1.03);
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                text-align: center;
            }

            .teacher-form-container {
                padding: 20px;
            }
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
                    <li><a href="{{ route('teachers.index') }}" class="active"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}"><i class="fas fa-boxes"></i> Inventory</a></li>
                    <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="{{ url('/') }}"><i class="fas fa-sign-out-alt"></i> Keluar ke Welcome</a></li>
                </ul>

                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah anda yakin akan keluar?')" style="margin-top: 15px;">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-white/20">
                        <i class="fas fa-lock-open"></i> Logout
                    </button>
                </form>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="teacher-form-container">
                    <h2>Tambah Guru</h2>

                    <form action="{{ route('teachers.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nip">NIP</label>
                            <input type="text" id="nip" name="nip" placeholder="Masukkan NIP guru" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" placeholder="Contoh: Guru Mapel Matematika" required>
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No HP</label>
                            <input type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email guru" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="is_active">Status Aktif</label>
                            <select id="is_active" name="is_active" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div class="btn-wrapper">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</x-app-layout>
