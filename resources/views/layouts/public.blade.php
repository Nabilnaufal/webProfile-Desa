<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Desa Marindal 2')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="icon" href="{{ asset('images/' . $appSettings->logo) }}">
    @stack('styles')
</head>

<body class="antialiased selection:bg-sky-300/30 selection:text-white">
    @include('partials.public-header', ['activePage' => trim($__env->yieldContent('active', ''))])

    <main>
        @yield('content')
    </main>

    @yield('after_main')

    @yield('footer')

    @yield('after_footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="{{ asset('assets/js/ui.js') }}"></script>
    @stack('scripts')
</body>

</html>
