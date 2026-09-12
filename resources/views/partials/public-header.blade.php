@php
    $activePage = $activePage ?? '';
@endphp

<header class="site-header">
    <div
        class="container nav-inner flex items-center justify-between gap-5 w-auto min-h-16.5 py-2.5 pr-[13px] pl-4.5 max-[640px]:min-h-14 max-[640px]:py-2 max-[640px]:px-2.5">
        <a class="brand" href="{{ route('home') }}">
            @if ($appSettings->logo)
                <img class="brand-logo" src="{{ asset('images/' . $appSettings->logo) }}"
                    alt="Logo {{ $appSettings->nama_desa }}">
            @else
                <span class="brand-mark">DS</span>
            @endif
            <span>{{ $appSettings->nama_desa }}<small>Kabupaten Deli Serdang</small></span>
        </a>
        <nav class="nav-links">
            <a @class(['active' => $activePage === 'home']) href="{{ route('home') }}">Home</a>
            <a @class(['active' => $activePage === 'profile']) href="{{ route('profile') }}">Profil Desa</a>
            <a @class(['active' => $activePage === 'units']) href="{{ route('units.index') }}">Lembaga Desa</a>
            <a @class(['active' => $activePage === 'agenda']) href="{{ route('agenda.index') }}">Agenda</a>
            <a @class(['active' => $activePage === 'news']) href="{{ route('news') }}">Berita</a>
            <a @class(['active' => $activePage === 'gallery']) href="{{ route('gallery') }}">Galeri</a>
            <a @class(['active' => $activePage === 'contact']) href="{{ route('contact') }}">Kontak</a>
            <a href="#">Bumdes</a>
        </nav>
        <button class="menu-btn" data-menu aria-expanded="false" aria-controls="mobile-nav"
            aria-label="Buka menu">☰</button>
    </div>
    <nav id="mobile-nav" class="mobile-panel container" data-mobile-panel>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('profile') }}">Profil Desa</a>
        <a href="{{ route('units.index') }}">Lembaga Desa</a>
        <a href="{{ route('agenda.index') }}">Agenda</a>
        <a href="{{ route('news') }}">Berita</a>
        <a href="{{ route('gallery') }}">Galeri</a>
        <a href="{{ route('contact') }}">Kontak</a>
        <a href="#">Bumdes</a>
    </nav>
</header>
