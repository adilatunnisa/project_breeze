<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Siswa') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #eef2ff;
            color: #1f2937;
        }

        .dashboard-container {
            display: flex;
            min-height: 90vh;
            gap: 20px;
            margin-top: 20px;
        }

        /* === SIDEBAR === */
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
            letter-spacing: 1px;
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

        /* === MAIN CONTENT === */
        .main-content {
            flex: 1;
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h3.title {
            color: #4c1d95;
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-add {
            background: #7c3aed;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 18px;
            font-weight: 600;
            transition: 0.3s ease;
            text-decoration: none;
        }

        .btn-add:hover {
            background: #6d28d9;
        }

        /* === TABLE === */
        .table-wrapper {
            text-align: center;
            display: flex;
            justify-content: center;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            max-width: 1200px;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        thead {
            background-color: #7c3aed;
            color: #fff;
        }

        th, td {
            padding: 14px 16px;
            text-align: center;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) { background-color: #f9fafb; }
        tbody tr:nth-child(odd) { background-color: #ffffff; }

        tbody tr:hover {
            background-color: #ede9fe;
            transition: 0.2s;
        }

        .badge {
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }

        .bg-success { background-color: #16a34a; color: #fff; }
        .bg-danger { background-color: #dc2626; color: #fff; }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .icon-eye { color: #3b82f6; }
        .icon-edit { color: #f59e0b; }
        .icon-delete { color: #ef4444; }

        /* === DATATABLES CUSTOM === */
        .dataTables_wrapper {
            font-family: 'Poppins', sans-serif;
            margin-top: 10px;
        }

        .dataTables_length {
            float: left !important;
            margin-bottom: 15px;
        }

        .dataTables_length label {
            font-weight: 600;
            color: #4c1d95;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dataTables_length select {
            border: 2px solid #c4b5fd;
            border-radius: 10px;
            padding: 6px 12px;
            background: #f5f3ff;
            color: #4c1d95;
            font-weight: 500;
            outline: none;
            transition: all 0.3s ease;
        }

        .dataTables_length select:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
            background: #fff;
        }

        .dataTables_filter {
            float: right !important;
            margin-bottom: 15px;
        }

        .dataTables_filter label {
            font-weight: 600;
            color: #4c1d95;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dataTables_filter input {
            border: 2px solid #c4b5fd;
            border-radius: 10px;
            padding: 6px 12px;
            outline: none;
            background: #f5f3ff;
            color: #4c1d95;
            transition: all 0.3s ease;
            width: 220px;
        }

        .dataTables_filter input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
            background: #ffffff;
        }

        .dataTables_info {
            color: #4c1d95;
            margin-top: 10px;
            font-weight: 500;
        }

        .dataTables_paginate {
            margin-top: 15px;
            text-align: right;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #ede9fe;
            color: #4c1d95 !important;
            border: none;
            border-radius: 8px;
            padding: 6px 10px;
            margin: 0 3px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #7c3aed;
            color: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #7c3aed !important;
            color: white !important;
            font-weight: 600;
        }

        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; text-align: center; }
        }

        @media (max-width: 768px) {
            .dataTables_length,
            .dataTables_filter {
                float: none !important;
                text-align: center;
                margin-bottom: 10px;
            }
        }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <h2>CoreAD</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}"><i class="fas fa-user-graduate"></i> Students</a></li>
                    <li><a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.index') ? 'active' : '' }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}" class="{{ request()->routeIs('inventories.index') ? 'active' : '' }}"><i class="fas fa-boxes"></i> Inventory</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="{{ url('/') }}"><i class="fas fa-sign-out-alt"></i> Keluar ke Welcome</a></li>

                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah anda yakin akan keluar?')" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-white/20">
                            <i class="fas fa-lock-open"></i> Logout
                        </button>
                    </form>
                </ul>
            </div>

            <!-- Main content -->
            <div class="main-content">
                <div class="header-actions">
                    <h3 class="title mb-0">
                        <i class="fas fa-user-graduate text-purple-700"></i> Daftar Siswa
                    </h3>
                    <a href="{{ route('students.create') }}" class="btn-add">
                        <i class="fas fa-plus"></i> Tambah Siswa
                    </a>
                </div>

                <div class="table-wrapper">
                    <table id="studentTable" class="display nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Lengkap</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th>Jurusan</th>
                                <th>Angkatan</th>
                                <th>No HP</th>
                                <th>Added By</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $index => $student)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $student->nisn }}</td>
                                    <td>{{ $student->nama_lengkap }}</td>
                                    <td>{{ $student->tempat_lahir }}</td>
                                    <td>{{ $student->tanggal_lahir }}</td>
                                    <td>{{ $student->alamat }}</td>
                                    <td>{{ $student->jurusan }}</td>
                                    <td>{{ $student->angkatan }}</td>
                                    <td>{{ $student->no_hp }}</td>
                                    <td>{{ $student->added_by }}</td>
                                    <td>
                                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('students.show', $student->id) }}" title="Detail">
                                                <i class="fas fa-eye icon-eye"></i>
                                            </a>
                                            <a href="{{ route('students.edit', $student->id) }}" title="Edit">
                                                <i class="fas fa-pen icon-edit"></i>
                                            </a>
                                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus">
                                                    <i class="fas fa-trash icon-delete"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-gray-500">Belum ada data siswa</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome & DataTables -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
    $(document).ready(function() {
        var t = $('#studentTable').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[2, 'asc']], // default sorting berdasarkan Nama Lengkap
            columnDefs: [
                { orderable: false, targets: [0, 11] } // kolom No & Aksi tidak bisa di-sort
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" },
                zeroRecords: "Tidak ada data yang cocok."
            }
        });

        // === Jaga nomor urut agar tetap benar saat di-sort atau di-search ===
        t.on('order.dt search.dt', function() {
            let i = 1;
            t.cells(null, 0, { search: 'applied', order: 'applied' })
                .every(function() {
                    this.data(i++);
                });
        }).draw();
    });
</script>

</x-app-layout>
