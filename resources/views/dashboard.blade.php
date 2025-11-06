<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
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
        }

        /* === WELCOME CARD === */
        .welcome-card {
            background: linear-gradient(135deg, #a78bfa, #c084fc);
            text-align: center;
            border-radius: 16px;
            padding: 50px 25px;
            margin-bottom: 50px;
            color: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            animation: fadeIn 1s ease forwards;
            opacity: 0;
        }

        .welcome-card::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            animation: pulse 6s infinite linear;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        @keyframes pulse {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .welcome-card h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .welcome-card p {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* === DASHBOARD CARDS === */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .dashboard-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 20px;
            padding: 25px 30px;
            color: white;
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.15;
            background: white;
            border-radius: 20px;
            transform: scale(0);
            transition: transform 0.5s ease;
        }

        .dashboard-card:hover::before {
            transform: scale(1);
        }

        .dashboard-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .card-icon {
            font-size: 3.5rem;
            opacity: 0.9;
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover .card-icon {
            transform: scale(1.15);
        }

        .card-info {
            text-align: right;
        }

        .card-info h3 {
            font-size: 1.2rem;
            margin-bottom: 6px;
        }

        .card-info span {
            font-size: 2rem;
            font-weight: 800;
        }

        .card-info p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .card-students { background: linear-gradient(135deg, #38bdf8, #0ea5e9); }
        .card-teachers { background: linear-gradient(135deg, #facc15, #f97316); }
        .card-inventory { background: linear-gradient(135deg, #34d399, #059669); }

        @media (max-width: 768px) {
            .dashboard-container { flex-direction: column; }
            .sidebar { width: 100%; text-align: center; }
        }
    </style>

    <div class="py-8 px-6">
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <h2>CoreAD</h2>
                <p style="text-align: center; font-size: 0.9rem; margin-bottom: 20px;">
                    Login sebagai: <strong>{{ Auth::user()->name }}</strong>
                </p>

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

            <!-- Main Content -->
            <div class="main-content">
                <div class="welcome-card">
                    <h1>Selamat Datang di <strong>CoreAD Dashboard</strong> 🎉</h1>
                    <p>Kelola data siswa, guru, dan inventaris dengan pengalaman visual yang menarik dan efisien.</p>
                </div>

                <div class="dashboard-cards">
                    <div class="dashboard-card card-students" onclick="location.href='{{ route('students.index') }}'">
                        <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                        <div class="card-info">
                            <h3>Students</h3>
                            <span>{{ $studentCount }}</span>
                            <p>Siswa terdata</p>
                        </div>
                    </div>

                    <div class="dashboard-card card-teachers" onclick="location.href='{{ route('teachers.index') }}'">
                        <div class="card-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <div class="card-info">
                            <h3>Teachers</h3>
                            <span>{{ $teacherCount }}</span>
                            <p>Guru terdata</p>
                        </div>
                    </div>

                    <div class="dashboard-card card-inventory" onclick="location.href='{{ route('inventories.index') }}'">
                        <div class="card-icon"><i class="fas fa-boxes"></i></div>
                        <div class="card-info">
                            <h3>Inventory</h3>
                            <span>{{ $inventoryCount }}</span>
                            <p>Barang terdata</p>
                        </div>
                    </div>
                </div>

                @yield('content')
            </div>
        </div>
    </div>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</x-app-layout>
