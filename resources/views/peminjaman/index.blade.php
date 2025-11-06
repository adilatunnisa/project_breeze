<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Peminjaman') }}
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

        .dataTables_wrapper {
            font-family: 'Poppins', sans-serif;
            margin-top: 10px;
        }

        .dataTables_length label, .dataTables_filter label {
            font-weight: 600;
            color: #4c1d95;
        }

        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; text-align: center; }
        }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <div class="sidebar">
                <h2>CoreAD</h2>
                <ul>
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}"><i class="fas fa-user-graduate"></i> Students</a></li>
                    <li><a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.index') ? 'active' : '' }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                    <li><a href="{{ route('inventories.index') }}" class="{{ request()->routeIs('inventories.index') ? 'active' : '' }}"><i class="fas fa-boxes"></i> Inventory</a></li>
                    <li><a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.index') ? 'active' : '' }}"><i class="fas fa-handshake"></i> Peminjaman</a></li>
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

            <div class="main-content">
                <div class="header-actions">
                    <h3 class="title mb-0">
                        <i class="fas fa-handshake text-purple-700"></i> Data Peminjaman
                    </h3>
                    <a href="{{ route('peminjaman.create') }}" class="btn-add">
                        <i class="fas fa-plus"></i> Tambah Peminjaman
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-wrapper">
                    <table id="peminjamanTable" class="display nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Role</th>
                                <th>ID Peminjam</th>
                                <th>ID Barang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Keterangan</th>
                                <th>Added By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->role }}</td>
                                <td>{{ $p->peminjam_id }}</td>
                                <td>{{ $p->barang_id }}</td>
                                <td>{{ $p->tanggal_pinjam }}</td>
                                <td>{{ $p->tanggal_kembali }}</td>
                                <td>{{ $p->keterangan }}</td>
                                <td>{{ $p->added_by }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-500">Belum ada data peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            var t = $('#peminjamanTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[1, 'asc']],
                columnDefs: [{ orderable: false, targets: [0] }],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" },
                    zeroRecords: "Tidak ada data yang cocok."
                }
            });

            t.on('order.dt search.dt', function() {
                let i = 1;
                t.cells(null, 0, { search: 'applied', order: 'applied' })
                    .every(function() { this.data(i++); });
            }).draw();
        });
    </script>
</x-app-layout>
