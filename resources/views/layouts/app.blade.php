<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Aplikasi Catatan Keuangan Pribadi')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e6f0ff, #cce0ff);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1a1a1a;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #66a3ff, #99bbff);
            box-shadow: 0 4px 12px rgba(102, 163, 255, 0.35);
            padding: 1rem 2rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.9rem;
            color: #003366 !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand i {
            font-size: 1.8rem;
            color: #0059b3;
        }
        .nav-link {
            color: #003366;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: color 0.3s ease, background-color 0.3s ease, transform 0.2s ease;
            border-radius: 0.4rem;
            padding: 0.4rem 0.8rem;
        }
        .nav-link i {
            font-size: 1.2rem;
        }
        .nav-link:hover {
            background-color: rgba(102, 163, 255, 0.25);
            color: #002244 !important;
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(102,163,255,0.3);
        }
        .nav-link.active {
            background-color: #0059b3;
            color: #fff !important;
            font-weight: 700;
            box-shadow: 0 0 10px #0059b3;
        }

        /* Main content */
        main.container {
            flex: 1;
            max-width: 960px;
            margin: 3rem auto 4rem auto;
            background: #fff;
            color: #1a1a1a;
            padding: 2.5rem 3rem;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
        }
        main.container:hover {
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.15);
        }

        /* Footer */
        .footer {
            background: #99bbff;
            color: #003366;
            text-align: center;
            padding: 1.5rem 1rem;
            font-size: 0.9rem;
            letter-spacing: 0.08em;
            box-shadow: inset 0 1px 4px rgba(255, 255, 255, 0.3);
            user-select: none;
        }
        .footer a {
            color: #003366;
            margin: 0 0.6rem;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 600;
        }
        .footer a:hover {
            color: #002244;
        }
        .footer .bi {
            vertical-align: middle;
            font-size: 1.3rem;
        }
    </style>

    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('transaksi.index') }}">
                <i class="bi bi-wallet2"></i> TransaksiKu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transaksi.index') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                            <i class="bi bi-list-check"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pemasukan.*') ? 'active' : '' }}" href="{{ route('pemasukan.index') }}">
                            <i class="bi bi-cash-stack"></i> Pemasukan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}" href="{{ route('pengeluaran.index') }}">
                            <i class="bi bi-cart-dash"></i> Pengeluaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <!-- Autentikasi -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

    {{-- Konten Utama --}}
    <main class="container shadow-sm">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container d-flex justify-content-center align-items-center gap-3 flex-wrap">
            <span>&copy; {{ date('Y') }} TransaksiKu - Aplikasi Manajemen Keuangan Sederhana</span>
            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
    </footer>

    <!-- Bootstrap Bundle (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
