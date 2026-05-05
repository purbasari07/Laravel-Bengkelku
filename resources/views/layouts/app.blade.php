<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelKu Dashboard</title>
    
    <!-- FAVICON -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><defs><linearGradient id=%22g%22 x1=%220%%22 y1=%220%%22 x2=%22100%%22 y2=%22100%%22><stop offset=%220%%22 stop-color=%22%231245cc%22/><stop offset=%22100%%22 stop-color=%22%2300cfff%22/></linearGradient></defs><rect width=%22100%22 height=%22100%22 rx=%2225%22 fill=%22url(%23g)%22/><text y=%2250%22 x=%2250%22 font-size=%2260%22 dominant-baseline=%22central%22 text-anchor=%22middle%22>🔧</text></svg>">

    <!-- MAZER CSS -->
    <link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('template/mazer/dist/assets/compiled/css/iconly.css') }}">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        #main { transition: margin-left .3s ease; }
    </style>
    @yield('styles')
</head>

<body>

<div id="app">

    <!-- SIDEBAR -->
    <div id="sidebar">
        <div class="sidebar-wrapper active">

            <div class="sidebar-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4>🔧 BengkelKu</h4>
                        @auth
                        <small style="opacity:.6;font-size:11px;display:block;margin-top:4px;">
                            {{ ucfirst(auth()->user()->role) }} &bull; {{ auth()->user()->name }}
                            </small>
                        @endauth
                    </div>
                    <div class="sidebar-toggler x">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>

            <div class="sidebar-menu">
                <ul class="menu">

                    <li class="sidebar-title">Menu</li>

                    {{-- Dashboard: all authenticated --}}
                    <li class="sidebar-item {{ request()->is('dashboard') || request()->is('admin') ? 'active' : '' }}">
                        <a href="/dashboard" class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-title">Operasional</li>

                    {{-- MASTER DATA: Admin Only --}}
                    @if(auth()->user()->role === 'admin')                    
                    <li class="sidebar-item {{ request()->is('user*') ? 'active' : '' }}">
                        <a href="/user" class="sidebar-link">
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen User</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->is('carousel*') ? 'active' : '' }}">
                        <a href="{{ route('carousel.index') }}" class="sidebar-link">
                            <i class="bi bi-images"></i>
                            <span>Carousel Landing</span>
                        </a>
                    </li>
                    @endif

                    {{-- Booking / Antrean: kasir, mekanik, customer --}}
                    @if(in_array(auth()->user()->role, ['kasir', 'mekanik', 'customer']))
                    <li class="sidebar-item {{ request()->is('booking') ? 'active' : '' }}">
                        <a href="/booking" class="sidebar-link">
                            <i class="bi bi-calendar-check-fill"></i>
                            <span>{{ in_array(auth()->user()->role, ['kasir', 'mekanik']) ? 'Antrean Booking' : 'Booking' }}</span>
                        </a>
                    </li>
                    @endif

                    {{-- Walk-in Booking: Kasir & Mekanik --}}
                    @if(in_array(auth()->user()->role, ['kasir', 'mekanik']))
                    <li class="sidebar-item {{ request()->is('booking/offline') ? 'active' : '' }}">
                        <a href="{{ route('booking.offline') }}" class="sidebar-link">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Booking Walk-in</span>
                        </a>
                    </li>
                    @endif

                    {{-- Vehicle: customer --}}
                    @if(in_array(auth()->user()->role, ['customer']))
                    <li class="sidebar-item {{ request()->is('vehicle*') ? 'active' : '' }}">
                        <a href="/vehicle" class="sidebar-link">
                            <i class="bi bi-car-front-fill"></i>
                            <span>Kendaraan</span>
                        </a>
                    </li>
                    @endif

                    {{-- Services: admin only (as per new request: admin = service) --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="sidebar-item {{ request()->is('services*') ? 'active' : '' }}">
                        <a href="/services" class="sidebar-link">
                            <i class="bi bi-wrench-adjustable"></i>
                            <span>Layanan Service</span>
                        </a>
                    </li>
                    @endif

                    {{-- Sparepart: admin only (as per new request: admin = sparepart) --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="sidebar-item {{ request()->is('sparepart*') ? 'active' : '' }}">
                        <a href="/sparepart" class="sidebar-link">
                            <i class="bi bi-gear-fill"></i>
                            <span>Sparepart</span>
                        </a>
                    </li>
                    @endif

                    {{-- Transaksi & Pembayaran: kasir, customer --}}
                    @if(in_array(auth()->user()->role, ['kasir', 'customer']))
                    <li class="sidebar-item {{ (request()->is('transaksi*') || request()->is('payment*')) && !request()->is('transaksi/direct-sparepart') ? 'active' : '' }}">
                        <a href="/transaksi" class="sidebar-link">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Transaksi & Bayar</span>
                        </a>
                    </li>
                    @endif

                    {{-- Direct Sparepart Sale: Kasir Only --}}
                    @if(auth()->user()->role === 'kasir')
                    <li class="sidebar-item {{ request()->is('transaksi/direct-sparepart') ? 'active' : '' }}">
                        <a href="{{ route('transaksi.direct-sparepart') }}" class="sidebar-link">
                            <i class="bi bi-cart-plus-fill"></i>
                            <span>Jual Sparepart</span>
                        </a>
                    </li>
                    @endif

                    {{-- Laporan: owner only --}}
                    @if(auth()->user()->role === 'owner')
                    <li class="sidebar-item {{ request()->is('reports*') ? 'active' : '' }}">
                        <a href="/reports" class="sidebar-link">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Laba/Rugi</span>
                        </a>
                    </li>
                    @endif

                    <li class="sidebar-item {{ request()->is('profile*') ? 'active' : '' }}">
                        <a href="{{ route('profile.edit') }}" class="sidebar-link">
                            <i class="bi bi-person-fill"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
            <!-- Custom toggle for desktop -->
            <a href="#" class="desktop-toggle d-none d-xl-block" style="color: var(--bs-body-color);">
                <i class="bi bi-list fs-3"></i>
            </a>
        </header>

        <div class="page-content p-4 pt-0">

            <!-- ISI HALAMAN -->
            @yield('content')

        </div>
    </div>

</div>

<!-- MAZER JS -->
<script src="{{ asset('template/mazer/dist/assets/compiled/js/app.js') }}"></script>
<script>
    // Desktop Toggle
    document.querySelector('.desktop-toggle').addEventListener('click', function(e) {
        e.preventDefault();
        document.body.classList.toggle('sidebar-hide');
    });

    // Mobile Toggle (Burger)
    document.querySelector('.burger-btn').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('sidebar').classList.add('active');
    });

    // Mobile Close (X)
    document.querySelector('.sidebar-hide').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('sidebar').classList.remove('active');
    });
</script>

@yield('scripts')

</body>
</html>