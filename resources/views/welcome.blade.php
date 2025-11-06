<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoreAD | Gudang Ide</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* CSS Reset and Base Styles */
        *, *::before, *::after {
            box-sizing: border-box; /* Ensures padding and border are included in the element's total width and height */
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #4c294eff 0%, #1e293b 100%);
            font-family: 'Poppins', sans-serif;
            color: #fff;
            min-height: 100vh;
            line-height: 1.6;
            overflow-x: hidden; /* Prevents horizontal scroll */
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 3rem; /* Reduced vertical padding slightly for a cleaner look */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 10;
        }

        nav .logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.5rem; /* Slightly larger logo text */
            color: #fff;
            letter-spacing: 1px;
        }

        nav .logo img {
            width: 36px; /* Slightly larger logo image */
            margin-right: 0.5rem;
        }

        nav .menu a {
            margin-left: 1rem;
            padding: 0.6rem 1.25rem; /* Adjusted button padding */
            border-radius: 9999px; /* Fully rounded buttons */
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            white-space: nowrap;
        }

        /* Button Colors */
        nav .menu a.login {
            background: #4f46e5;
        }

        nav .menu a.login:hover {
            background: #4338ca;
            transform: translateY(-2px); /* Subtle hover lift */
        }

        nav .menu a.register {
            background: #ec4899;
        }

        nav .menu a.register:hover {
            background: #db2777;
            transform: translateY(-2px);
        }
        
        nav .menu a.dashboard {
            background: #b956adff;
        }

        nav .menu a.dashboard:hover {
            background: #a34b9bff; /* Adjusted dashboard hover for better contrast */
            transform: translateY(-2px);
        }


        /* --- Hero Section --- */
        .hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            padding: 6rem 1rem 2rem 1rem; /* Added top padding to clear the fixed navbar */
            
            /* Enhanced background gradients for visual interest */
            background: radial-gradient(circle at 10% 20%, rgba(192, 97, 213, 0.4), transparent 50%),
                        radial-gradient(circle at 90% 80%, rgba(183, 83, 133, 0.4), transparent 50%);
        }

        .hero h1 {
            font-size: 5rem; /* Larger heading */
            font-weight: 800;
            margin-bottom: 0.5rem; /* Reduced margin */
            letter-spacing: -2px;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Added subtle text shadow */
        }

        .hero h1 span {
            color: #9f5ecbff;
        }

        .hero p {
            font-size: 1.15rem; /* Slightly adjusted font size */
            color: #e2e8f0; /* Lighter text for better contrast */
            max-width: 650px; /* Wider text block */
            margin-bottom: 2.5rem; /* Increased margin */
            font-weight: 400;
        }

        .hero .actions a {
            margin: 0 0.75rem;
            padding: 1rem 2rem; /* Larger CTA buttons */
            border-radius: 9999px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        }
        
        /* CTA Button Colors */
        .hero .actions a:first-child { /* "Jelajahi Ide" */
            background: #9d3aa2ff;
        }

        .hero .actions a:first-child:hover {
            background: #c167a0ff;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
        }

        .hero .actions a:last-child { /* "Login / Masuk" */
            background: #834c8bff;
        }

        .hero .actions a:last-child:hover {
            background: #c683e0ff;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
        }

        /* --- Responsiveness --- */
        @media (max-width: 768px) {
            nav {
                padding: 1rem 1.5rem;
            }
            
            nav .logo {
                font-size: 1.25rem;
            }
            
            nav .menu a {
                margin-left: 0.5rem;
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
            }
            
            .hero h1 {
                font-size: 3.5rem;
            }

            .hero p {
                font-size: 1rem;
                max-width: 90%;
            }
            
            .hero .actions {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero .actions a {
                width: 100%;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">
            <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" alt="Book Logo">
            CoreAD
        </div>
        <div class="menu">
            @if (Route::has('login'))
                @auth
                    {{-- Tampilkan tombol Dashboard jika user sudah login --}}
                    <a href="{{ url('/dashboard') }}" class="dashboard">Dashboard</a>
                @else
                    {{-- Tampilkan tombol Login dan Register jika user belum login --}}
                    <a href="{{ route('login') }}" class="login">Login</a>
                    
                    {{-- Tambahkan kembali tombol Register, asumsikan route 'register' ada --}}
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="register">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>
    <section class="hero">
        <h1>CORE<span style="color: #ec4899;">AD</span></h1> {{-- Sedikit modifikasi warna span agar lebih kontras --}}
        <p>Gudang ide tempat kekacauan, eksperimen, dan pencarian menemukan bentuknya. Dari kegagalan hingga keberhasilan, setiap karya adalah jejak perjalanan yang terus tumbuh.</p>
        <div class="actions">
            <a href="#">Kepo Isi data</a>
        </div>
    </section>

</body>
</html>