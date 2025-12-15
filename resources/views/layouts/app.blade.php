<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TransaksiKu - Catatan Keuangan')</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --main-gradient: linear-gradient(135deg, #4e73df, #2e59d9);
            --hover-color: rgba(255, 255, 255, 0.1);
            --background: #f4f7fb;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--main-gradient);
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding: 2rem 1.2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1030;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.08);
        }

        .brand {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link {
            color: #e4eaf5;
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--hover-color);
            transform: translateX(5px);
        }

        .main-content {
            margin-left: 260px;
            padding: 3rem 2rem;
            width: 100%;
            background: #fff;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .footer {
            text-align: center;
            padding: 1.5rem 0 0.5rem;
            color: #666;
            border-top: 1px solid #eee;
            margin-top: 4rem;
            font-size: 0.9rem;
        }

        .footer a {
            color: #4e73df;
            margin: 0 0.5rem;
            font-size: 1.1rem;
        }

        .footer a:hover {
            color: #2e59d9;
        }

        .user-info {
            font-size: 0.95rem;
            color: #f8f9fc;
            margin-bottom: 0.8rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
                padding: 1rem;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 2rem 1rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <div>
            <div class="brand">
                <i class="bi bi-wallet2"></i> TransaksiKu
            </div>
            @foreach ([['route' => 'dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'], ['route' => 'transaksi.index', 'icon' => 'list-check', 'label' => 'Transaksi'], ['route' => 'pemasukan.index', 'icon' => 'cash-stack', 'label' => 'Pemasukan'], ['route' => 'pengeluaran.index', 'icon' => 'cart-dash', 'label' => 'Pengeluaran'], ['route' => 'kategori.index', 'icon' => 'tags', 'label' => 'Kategori'], ['route' => 'wishlist.index', 'icon' => 'heart', 'label' => 'Wishlist'], ['route' => 'anggaran.index', 'icon' => 'journal-text', 'label' => 'Anggaran']] as $item)
                <a class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                    href="{{ route($item['route']) }}">
                    <i class="bi bi-{{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div>
            @guest
                @if (Route::has('login'))
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                @endif
                @if (Route::has('register'))
                    <a class="nav-link" href="{{ route('register') }}">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                @endif
            @else
                <div class="user-info"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</div>
                <a class="nav-link" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            @endguest
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')

        <footer class="footer">
            &copy; {{ date('Y') }} TransaksiKu. Terima kasih telah menggunakan aplikasi ini.
            <div>
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
            </div>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
