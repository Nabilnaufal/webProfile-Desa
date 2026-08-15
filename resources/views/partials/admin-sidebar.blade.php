@php
    $activePage = $activePage ?? '';
@endphp

<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        <span class="brand-mark">DS</span>
        <span>{{ $appSettings->nama_desa }}</span>
    </a>
    <nav class="admin-nav">
        <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}"><i
                class="fa-solid fa-gauge-high fa-fw mr-2"></i>Dashboard</a>
        <a @class(['active' => $activePage === 'profile']) href="{{ route('admin.profile.index') }}"><i
                class="fa-solid fa-landmark fa-fw mr-2"></i>Profil Desa</a>
        <a @class(['active' => $activePage === 'government']) href="{{ route('admin.government.index') }}"><i
                class="fa-solid fa-users-gear fa-fw mr-2"></i>Pemerintahan</a>
        <a @class(['active' => $activePage === 'news']) href="{{ route('admin.news') }}"><i
                class="fa-solid fa-newspaper fa-fw mr-2"></i>Berita</a>
        <a @class(['active' => $activePage === 'gallery']) href="{{ route('admin.gallery') }}"><i
                class="fa-solid fa-images fa-fw mr-2"></i>Galeri</a>
        <a @class(['active' => $activePage === 'contact']) href="{{ route('admin.contact.index') }}"><i
                class="fa-solid fa-envelope fa-fw mr-2"></i>Pesan Masuk</a>
        {{-- <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users') }}"><i --}}
        {{--        class="fa-solid fa-users fa-fw mr-2"></i>Users</a> --}}
        <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings.index') }}"><i
                class="fa-solid fa-gear fa-fw mr-2"></i>Settings</a>
    </nav>
    <a class="btn light mt-7 mx-2.5 mb-0 inline-flex items-center justify-center gap-2" href="{{ route('home') }}">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat website
    </a>
</aside>
