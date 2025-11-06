<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Siswa') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { background-color: #eef2ff; font-family: 'Poppins', sans-serif; color: #1f2937; }
        .dashboard-container { display: flex; min-height: 90vh; gap: 20px; margin-top: 20px; }

        /* Sidebar */
        .sidebar {
            width: 250px; background: linear-gradient(160deg, #7c3aed, #6d28d9); color: white;
            border-radius: 16px; padding: 25px; box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .sidebar h2 { text-align: center; margin-bottom: 35px; font-size: 1.7rem; font-weight: 700; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin: 12px 0; }
        .sidebar ul li a {
            display: flex; align-items: center; gap: 10px; color: white;
            text-decoration: none; padding: 10px 15px; border-radius: 10px;
            transition: all 0.3s ease; font-weight: 500;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active { background-color: rgba(255,255,255,0.2); transform: translateX(5px); }

        /* Main Content */
        .main-content {
            flex: 1; background: #ffffff; border-radius: 20px; padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Form Container */
        .student-form-container {
            background: #ffffff; border-radius: 12px; padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); max-width: 800px; margin: 0 auto;
        }
        .student-form-container h2 {
            color: #4c1d95; font-size: 22px; margin-bottom: 25px;
            font-weight: 600; text-align: center;
        }

        /* Form Elements */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #374151; font-weight: 500; }
        input, textarea, select {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;
            font-size: 15px; outline: none; transition: border 0.3s ease; background: #f5f3ff;
        }
        input:focus, textarea:focus, select:focus { border-color: #7c3aed; background: #fff; }
        textarea { resize: none; height: 80px; }

        /* Buttons */
        .btn-submit {
            background-color: #7c3aed; color: white; padding: 10px 20px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: 500; transition: background 0.3s;
        }
        .btn-submit:hover { background-color: #6d28d9; }
        .btn-cancel {
            background-color: #9ca3af; color: white; padding: 10px 20px; border: none;
            border-radius: 8px; cursor: pointer; font-weight: 500; text-decoration: none; margin-left: 10px;
        }
        .btn-cancel:hover { background-color: #6b7280; }

        @media (max-width: 768px) { .dashboard-container { flex-direction: column; } }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <h2>CoreAD</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="{{ route('students.index') }}" class="active"><i class="fas fa-user-graduate"></i> Students</a></li>
                    <li><a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}"><i class="fas fa-boxes"></i> Inventory</a></li>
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
                <div class="student-form-container">
                    <h2>📝 Edit Data Siswa</h2>
                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group"><label>NISN</label><input type="text" name="nisn" value="{{ $student->nisn }}" required></div>
                            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="{{ $student->nama_lengkap }}" required></div>
                            <div class="form-group"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="{{ $student->tempat_lahir }}" required></div>
                            <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ $student->tanggal_lahir }}" required></div>
                            <div class="form-group col-span-2"><label>Alamat</label><textarea name="alamat" rows="3" required>{{ $student->alamat }}</textarea></div>
                            <div class="form-group"><label>Jurusan</label><input type="text" name="jurusan" value="{{ $student->jurusan }}" required></div>
                            <div class="form-group"><label>Angkatan</label><input type="text" name="angkatan" value="{{ $student->angkatan }}" required></div>
                            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" value="{{ $student->no_hp }}" required></div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('students.index') }}" class="btn-cancel">Kembali</a>
                            <button type="submit" class="btn-submit">💾 Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</x-app-layout>
