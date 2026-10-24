@php
    $activePage = $activePage ?? '';
@endphp

<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        @if ($appSettings->logo)
            <img class="brand-logo" src="{{ asset('images/' . $appSettings->logo) }}"
                alt="Logo {{ $appSettings->nama_desa }}">
        @else
            <span class="brand-mark">DS</span>
        @endif
        <span>{{ $appSettings->nama_desa }}</span>
    </a>
    <nav class="admin-nav">
        <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}"><i
                class="fa-solid fa-gauge-high fa-fw mr-2"></i>Dashboard</a>
        <a @class(['active' => $activePage === 'profile']) href="{{ route('admin.profile.index') }}"><i
                class="fa-solid fa-landmark fa-fw mr-2"></i>Profil Desa</a>
        <a @class(['active' => $activePage === 'government']) href="{{ route('admin.government.index') }}"><i
                class="fa-solid fa-users-gear fa-fw mr-2"></i>Susunan Kabinet</a>
        <a @class(['active' => $activePage === 'units']) href="{{ route('admin.units.index') }}"><i
                class="fa-solid fa-sitemap fa-fw mr-2"></i>Lembaga Desa</a>
        <a @class(['active' => $activePage === 'agenda']) href="{{ route('admin.agenda.index') }}"><i
                class="fa-solid fa-calendar-days fa-fw mr-2"></i>Agenda</a>
        <a @class(['active' => $activePage === 'news']) href="{{ route('admin.news') }}"><i
                class="fa-solid fa-newspaper fa-fw mr-2"></i>Berita</a>
        <a @class(['active' => $activePage === 'gallery']) href="{{ route('admin.gallery') }}"><i
                class="fa-solid fa-images fa-fw mr-2"></i>Galeri</a>
        <a @class(['active' => $activePage === 'contact']) href="{{ route('admin.contact.index') }}"><i
                class="fa-solid fa-envelope fa-fw mr-2"></i>Pesan Masuk</a>
        @if (auth()->user()?->isSuperadmin())
            <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users') }}"><i
                    class="fa-solid fa-user-gear fa-fw mr-2"></i>Pengaturan User</a>
            <a @class(['active' => $activePage === 'account-profile']) href="{{ route('admin.account.profile') }}"><i
                    class="fa-solid fa-user fa-fw mr-2"></i>Profile</a>
            <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings.index') }}"><i
                    class="fa-solid fa-gear fa-fw mr-2"></i>Site Settings</a>
        @else
            <a @class(['active' => $activePage === 'account-profile']) href="{{ route('admin.account.profile') }}"><i
                    class="fa-solid fa-user fa-fw mr-2"></i>Profile</a>
        @endif
    </nav>
    <div class="mt-6 mx-2.5 space-y-2.5">
        <a class="btn light w-full inline-flex items-center justify-center gap-2" href="{{ route('home') }}"
            target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat website
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="btn ghost w-full inline-flex items-center justify-center mt-3 gap-2 text-red-600 hover:text-red-700 hover:bg-red-50 border border-red-200">
                <i class="fa-solid fa-right-from-bracket text-red-500"></i> Logout
            </button>
        </form>
    </div>
</aside>
