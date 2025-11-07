<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('style/global.css') }}">
    @yield(section: 'styles')
    <link rel="shortcut icon" href="{{ asset('img/logo-wp-circle.png') }}" type="image/x-icon">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.css') }}">

    <title>@yield('title', 'Bengkel Wahyu Putra')</title>
</head>

<body>
    <!-- NAVBAR -->
    @include('layouts.components.global.nav')
    <!-- NAVBAR END -->

    <!-- HEADER & BG FOTO -->
    <header>
        @yield('header')
    </header>
    <!-- HEADER & BG FOTO END -->

    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('layouts.components.global.footer')
    <!-- FOOTER END -->

    <script src="{{ asset('js/script.js') }}"></script>
    @yield('scripts')
</body>

</html>