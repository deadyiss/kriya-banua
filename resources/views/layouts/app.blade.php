<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kriya Banua — Marketplace Kerajinan Lokal Kalimantan Selatan')</title>
    <link rel="stylesheet" href="{{ asset('css/kriya-banua.css') }}">
    @stack('head')
</head>
<body>
    <header class="site-hdr">
        <div class="container">
            <div class="hdr-inner">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark" aria-hidden="true">KB</span>
                    <span class="brand-name">Kriya<span>Banua</span></span>
                </a>

                <form action="{{ route('catalog.index') }}" method="GET" class="search-form" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari sasirangan, purun, tenun Pagatan..." aria-label="Cari produk kerajinan">
                    <button type="submit">Cari</button>
                </form>

                <nav class="nav-row desktop-nav" aria-label="Navigasi utama">
                    <a href="{{ route('regions.index') }}" class="btn btn-sm btn-soft">Jelajahi 13 Daerah</a>
                    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-soft">Katalog</a>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline">Masuk</a>
                        <a href="{{ route('register.buyer') }}" class="btn btn-sm btn-primary">Daftar</a>
                    @else
                        @if(auth()->user()->hasRole('buyer'))
                            @php $cartCount = auth()->user()->cartItems()->sum('quantity'); @endphp
                            <a href="{{ route('buyer.cart.index') }}" class="btn btn-sm btn-outline">Keranjang ({{ $cartCount }})</a>
                            <a href="{{ route('buyer.orders.index') }}" class="btn btn-sm btn-outline">Pesanan Saya</a>
                            <a href="{{ route('buyer.addresses.index') }}" class="btn btn-sm btn-soft">Alamat</a>
                        @elseif(auth()->user()->hasRole('seller'))
                            <a href="{{ route('seller.dashboard') }}" class="btn btn-sm btn-secondary">Dashboard Toko</a>
                        @elseif(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.stores.index') }}" class="btn btn-sm btn-secondary">Panel Admin</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline">Keluar ({{ Str::words(auth()->user()->name, 1, '') }})</button>
                        </form>
                    @endguest
                </nav>

                <button type="button" class="btn btn-sm btn-soft mobile-toggle" onclick="document.getElementById('mDrawer').classList.toggle('open')" aria-label="Buka menu navigasi">
                    ☰ Menu
                </button>
            </div>

            <div class="mobile-drawer" id="mDrawer">
                <a href="{{ route('home') }}" class="btn btn-sm btn-soft w-full">Beranda</a>
                <a href="{{ route('regions.index') }}" class="btn btn-sm btn-soft w-full">Jelajahi 13 Daerah Kalsel</a>
                <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-soft w-full">Katalog Semua Produk</a>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline w-full">Masuk Akun</a>
                    <a href="{{ route('register.buyer') }}" class="btn btn-sm btn-primary w-full">Daftar Pembeli</a>
                    <a href="{{ route('register.seller') }}" class="btn btn-sm btn-secondary w-full">Daftar Sebagai Penjual</a>
                @else
                    @if(auth()->user()->hasRole('buyer'))
                        <a href="{{ route('buyer.cart.index') }}" class="btn btn-sm btn-outline w-full">Keranjang Multi-Toko</a>
                        <a href="{{ route('buyer.orders.index') }}" class="btn btn-sm btn-outline w-full">Pesanan Saya</a>
                        <a href="{{ route('buyer.addresses.index') }}" class="btn btn-sm btn-soft w-full">Buku Alamat Peta</a>
                    @elseif(auth()->user()->hasRole('seller'))
                        <a href="{{ route('seller.dashboard') }}" class="btn btn-sm btn-secondary w-full">Dashboard Penjual</a>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-sm btn-soft w-full">Kelola Produk</a>
                        <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-soft w-full">Pesanan Masuk</a>
                    @elseif(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.stores.index') }}" class="btn btn-sm btn-secondary w-full">Panel Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger w-full">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>

        @auth
            @if(auth()->user()->hasRole('seller'))
                <div class="role-subnav">
                    <div class="container">
                        <span>🏪 <b>Mode Penjual:</b></span>
                        <a href="{{ route('seller.dashboard') }}" class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">Ringkasan Toko</a>
                        <a href="{{ route('seller.products.index') }}" class="{{ request()->routeIs('seller.products.*') ? 'active' : '' }}">Produk & Stok</a>
                        <a href="{{ route('seller.orders.index') }}" class="{{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">Pesanan Masuk & Resi</a>
                        <a href="{{ route('seller.store.edit') }}" class="{{ request()->routeIs('seller.store.*') ? 'active' : '' }}">Profil & Titik Peta Toko</a>
                    </div>
                </div>
            @elseif(auth()->user()->hasRole('admin'))
                <div class="role-subnav">
                    <div class="container">
                        <span>🛡️ <b>Panel Admin:</b></span>
                        <a href="{{ route('admin.stores.index') }}" class="{{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">Verifikasi Penjual</a>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Master Kategori</a>
                        <a href="{{ route('admin.regions.index') }}" class="{{ request()->routeIs('admin.regions.*') ? 'active' : '' }}">13 Kabupaten/Kota</a>
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Kelola Pengguna</a>
                    </div>
                </div>
            @endif
        @endauth
    </header>

    <main>
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <b>Periksa kembali masukan Anda:</b>
                    <ul style="margin:6px 0 0;padding-left:18px">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="site-ftr">
        <div class="container" style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap">
            <div>
                <b style="color:#fff;font-size:16px">KriyaBanua</b> — Marketplace Multi-Penjual Kerajinan Lokal Kalimantan Selatan<br>
                <span>13 Kabupaten/Kota • Kurasi Perajin Terverifikasi • Ongkir Otomatis Haversine Berjenjang • Pembayaran Simulasi & Komisi 5%</span>
            </div>
            <div>
                Project Besar E-Commerce • Laravel 12 & MySQL 9.7<br>
                Peta oleh Leaflet 1.9.4 & © OpenStreetMap contributors
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
