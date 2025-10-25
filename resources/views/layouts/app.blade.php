<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPBU Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --color-primary: #4A00E0;
            --color-secondary: #8E2DE2;
            --color-light: #f8f9fa;
            --color-dark: #343a40;
            --color-text: #555;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-light);
            color: var(--color-text);
            display: flex;
        }

        /* == Bagian Sidebar == */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            /* Gradient Cantik untuk Sidebar */
            background-image: linear-gradient(180deg, var(--color-primary), var(--color-secondary));
            color: white;
            padding: 1.5rem 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .sidebar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
            color: white;
            text-decoration: none;
        }
        .sidebar-brand i {
            margin-right: 10px;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            padding: 0.8rem;
        }
        .nav-link i {
            margin-right: 12px;
            width: 20px;
        }
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* == Bagian Konten == */
        .main-content {
            margin-left: 260px; /* Lebar sidebar */
            width: calc(100% - 260px);
            padding: 2rem;
            flex-grow: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .header h1 {
            font-weight: 600;
            color: var(--color-dark);
        }

        /* == Card Modern == */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease; /* Animasi hover */
        }
        .card:hover {
            transform: translateY(-5px); /* Animasi hover */
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }
        .card-body {
            padding: 1.5rem;
        }
        .card-title-icon {
            font-size: 1.5rem;
            padding: 1rem;
            border-radius: 10px;
            margin-right: 1rem;
            color: white;
        }
        /* Memberi warna berbeda untuk tiap icon */
        .icon-sales { background-color: #198754; }
        .icon-trans { background-color: #0dcaf0; }
        .icon-fuel { background-color: #ffc107; }

    </style>
</head>
<body>

    <nav class="sidebar">
        <a href="#" class="sidebar-brand">
            <i class="bi bi-fuel-pump-fill"></i>
            <span>SPBU-App</span>
        </a>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-receipt"></i>
                    Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-droplet-fill"></i>
                    Stok BBM
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-people-fill"></i>
                    Karyawan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-person-fill-gear"></i>
                    Manajemen User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-gear-fill"></i>
                    Pengaturan
                </a>
            </li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="header">
            <h1>@yield('title', 'Dashboard')</h1>
            {{-- Kita tambahkan class d-flex agar sejajar --}}
            <div class="user-profile d-flex align-items-center">
            <div class="user-profile">
               <span>Halo, <strong>{{ Auth::user()->name }}</strong></span>
                <img src="https://via.placeholder.com/40" class="rounded-circle ms-2" alt="User">
            
                <form action="{{ route('logout') }}" method="POST" class="ms-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 20px;">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            </div>
            
        </header>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
</html>