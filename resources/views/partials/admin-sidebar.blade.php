@php
    $activePage = $activePage ?? '';
@endphp

<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        <span class="brand-mark">DS</span>
        <span>Desa Sukamaju<small>Panel Admin</small></span>
    </a>
    <nav class="admin-nav">
        <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
        <a @class(['active' => $activePage === 'profile']) href="{{ route('admin.profile') }}">◌ &nbsp; Profil Desa</a>
        <a @class(['active' => $activePage === 'government']) href="{{ route('admin.government') }}">♙ &nbsp; Pemerintahan</a>
        <a @class(['active' => $activePage === 'news']) href="{{ route('admin.news') }}">▱ &nbsp; Berita</a>
        <a @class(['active' => $activePage === 'gallery']) href="{{ route('admin.gallery') }}">▧ &nbsp; Galeri</a>
        <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users') }}">◉ &nbsp; Users</a>
        <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings') }}">⚙ &nbsp; Settings</a>
    </nav>
    <a class="btn light mt-7 mx-2.5 mb-0" href="{{ route('home') }}">Lihat website ↗</a>
</aside>
