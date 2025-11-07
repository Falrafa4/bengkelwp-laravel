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

    <title>@yield('title', 'Admin - Bengkel Wahyu Putra')</title>
</head>

<body>
    <!-- NAVBAR -->
    @include('layouts.components.global.nav')
    <!-- NAVBAR END -->

    <main>
        @include('layouts.components.admin.sidebar')
        @yield('content')
    </main>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>

</html>