<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portfolio - Muhammad Reyka Agastya')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="antialiased">
    @include('partials.navbar')

    <main class="min-h-screen pt-14 sm:pt-16">
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        // Initialize Feather Icons
        feather.replace();

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = document.getElementById('menuIcon');
        
        if (mobileMenuBtn && mobileMenu) {
            let isOpen = false;
            mobileMenuBtn.addEventListener('click', () => {
                isOpen = !isOpen;
                if (isOpen) {
                    mobileMenu.classList.add('open');
                    document.body.style.overflow = 'hidden';
                    menuIcon.innerHTML = feather.icons['x'].toSvg({ width: 24, height: 24 });
                } else {
                    mobileMenu.classList.remove('open');
                    document.body.style.overflow = '';
                    menuIcon.innerHTML = feather.icons['menu'].toSvg({ width: 24, height: 24 });
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
