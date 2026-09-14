<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Admin') - Desa Marindal 2</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="icon"  href="{{ asset('images/' . $appSettings->logo) }}">
    @stack('styles')
</head>

<body class="admin-body antialiased selection:bg-sky-300/30 selection:text-white">
    <div class="admin-shell grid grid-cols-1 min-[961px]:grid-cols-[260px_minmax(0,1fr)] min-h-screen">
        @include('partials.admin-sidebar', ['activePage' => trim($__env->yieldContent('active', ''))])

        <main class="admin-main min-w-0">
            @yield('topbar')

            <div class="admin-content pt-7.5 pr-7.5 pb-10 pl-4.5 max-[960px]:pt-5 max-[960px]:px-3 max-[960px]:pb-8.5">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/ui.js') }}"></script>
    @stack('scripts')
</body>

</html>
