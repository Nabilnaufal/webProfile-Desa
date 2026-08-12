@php
    $activePage = $activePage ?? '';
@endphp

<header class="site-header">
    <div
        class="container nav-inner flex items-center justify-between gap-5 w-auto min-h-16.5 py-2.5 pr-[13px] pl-4.5 max-[640px]:min-h-14 max-[640px]:py-2 max-[640px]:px-2.5">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">DS</span>
            <span>{{ $appSettings->nama_desa }}<small>Kabupaten Deli Serdang</small></span>
        </a>
        <nav class="nav-links">
            <a @class(['active' => $activePage === 'home']) href="{{ route('home') }}">Home</a>
            <a @class(['active' => $activePage === 'profile']) href="{{ route('profile') }}">Profil Desa</a>
            <a @class(['active' => $activePage === 'government']) href="{{ route('government') }}">Pemerintahan</a>
            <a @class(['active' => $activePage === 'news']) href="{{ route('news') }}">Berita</a>
            <a @class(['active' => $activePage === 'gallery']) href="{{ route('gallery') }}">Galeri</a>
            <a @class(['active' => $activePage === 'contact']) href="{{ route('contact') }}">Kontak</a>
            <a href="#">Unit Desa & UMKM</a>
        </nav>
        <a class="btn" href="{{ route('admin.dashboard') }}">Login Admin</a>
        <button class="menu-btn" data-menu aria-expanded="false" aria-controls="mobile-nav"
            aria-label="Buka menu">☰</button>
    </div>
    <nav id="mobile-nav" class="mobile-panel container" data-mobile-panel>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('profile') }}">Profil Desa</a>
        <a href="{{ route('government') }}">Pemerintahan</a>
        <a href="{{ route('news') }}">Berita</a>
        <a href="{{ route('gallery') }}">Galeri</a>
        <a href="{{ route('contact') }}">Kontak</a>
        <a href="#">Unit Desa & UMKM</a>
        <a href="{{ route('admin.dashboard') }}">Login Admin</a>
    </nav>
</header>
