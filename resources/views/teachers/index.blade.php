<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Guru') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #eef2ff;
            color: #1f2937;
        }

        /* === LAYOUT === */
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
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* === HEADER === */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #4c1d95;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .title i {
            font-size: 1.8rem;
            color: #7c3aed;
        }

        .btn-add {
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s ease;
            box-shadow: 0 3px 10px rgba(124, 58, 237, 0.3);
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #6d28d9, #8b5cf6);
            transform: scale(1.05);
        }

        /* === TABLE === */
        .table-container {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            margin: 0 auto;
            width: 98%;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        thead {
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            color: #fff;
        }

        th, td {
            padding: 14px 16px;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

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
            gap: 10px;
        }

        .action-buttons a,
        .action-buttons button {
            background: none;
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .action-buttons a:hover,
        .action-buttons button:hover {
            transform: scale(1.15);
        }

        .icon-edit { color: #f59e0b; }
        .icon-delete { color: #ef4444; }

        /* === DATATABLE CUSTOM === */
        .dataTables_wrapper {
            margin-top: 10px;
            color: #4c1d95;
        }

        /* merapikan posisi search dan dropdown */
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label {
            font-weight: 600;
            color: #4c1d95;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 10px;
            border: 2px solid #c4b5fd;
            padding: 6px 10px;
            background: #f5f3ff;
            color: #4c1d95;
            outline: none;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
            background: #fff;
        }

        .dataTables_wrapper .dataTables_info {
            color: #4c1d95;
            font-weight: 500;
            margin-top: 10px;
        }

        .dataTables_wrapper .dataTables_paginate {
            margin-top: 12px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px;
            background: #ede9fe;
            color: #4c1d95 !important;
            margin: 0 3px;
            padding: 6px 10px;
            font-weight: 500;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #7c3aed;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #7c3aed !important;
            color: #fff !important;
            font-weight: 600;
        }

        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; text-align: center; }
            .dataTables_length, .dataTables_filter {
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
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="header-actions">
                    <div class="title"><i class="fas fa-chalkboard-teacher"></i> Daftar Guru</div>
                    <a href="{{ route('teachers.create') }}" class="btn-add">
                        <i class="fas fa-plus"></i> Tambah Guru
                    </a>
                </div>

                <div class="table-container">
                    <table id="teacherTable" class="display nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama Lengkap</th>
                                <th>Jabatan</th>
                                <th>No HP</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teachers as $index => $teacher)
                                <tr>
                                    <td></td>
                                    <td>{{ $teacher->nip }}</td>
                                    <td>{{ $teacher->nama_lengkap }}</td>
                                    <td>{{ $teacher->jabatan }}</td>
                                    <td>{{ $teacher->no_hp }}</td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>{{ $teacher->alamat }}</td>
                                    <td>
                                        <span class="badge {{ $teacher->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $teacher->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('teachers.edit', $teacher->id) }}" title="Edit">
                                                <i class="fas fa-edit icon-edit"></i>
                                            </a>
                                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                                    <td colspan="9" class="text-center text-gray-500">Belum ada data guru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- === JS & CSS LIBRARIES === -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#teacherTable').DataTable({
                responsive: true,
                pageLength: 10,
                columnDefs: [
                    { orderable: false, searchable: false, targets: 0 } // kolom No tidak bisa di-sort
                ],
                order: [[1, 'asc']],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" },
                    zeroRecords: "Tidak ada data yang cocok."
                }
            });

            // update nomor urut otomatis sesuai halaman & sorting
            table.on('order.dt search.dt draw.dt', function () {
                table.column(0, { search: 'applied', order: 'applied' })
                    .nodes()
                    .each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
            }).draw();
        });
    </script>
</x-app-layout>
