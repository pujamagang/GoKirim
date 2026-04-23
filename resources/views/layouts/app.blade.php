<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    <!-- Leaflet Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

<!-- MAIN CONTAINER -->
<div class="w-full lg:max-w-6xl mx-auto bg-white min-h-screen relative">

    <div class="min-h-screen bg-gray-100">

        <!-- NAVIGATION -->
        @include('layouts.navigation')

        <!-- PAGE HEADER -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="px-4 py-4">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- PAGE CONTENT -->
        <main class="pb-24">
            @yield('content')
        </main>

    </div>

</div>


<!-- BOTTOM NAVBAR (ONLY MOBILE) -->
<div class="fixed bottom-0 left-0 w-full bg-white border-t md:hidden">

    <div class="grid grid-cols-4 text-center text-xs">

        <!-- HOME -->
        <a href="/"
           class="py-2 {{ request()->is('/') ? 'text-green-500' : 'text-gray-500 hover:text-green-500' }}">
            <div class="text-xl">🏠</div>
            <p>Home</p>
        </a>

        <!-- KIRIM -->
        <a href="{{ route('kirim-barang') }}"
           class="py-2 {{ request()->routeIs('kirim-barang*') ? 'text-green-500' : 'text-gray-500 hover:text-green-500' }}">
            <div class="text-xl">📦</div>
            <p>Kirim</p>
        </a>

        <!-- ANTAR -->
        <a href="{{ route('antar-orang') }}"
           class="py-2 {{ request()->routeIs('antar-orang*') ? 'text-green-500' : 'text-gray-500 hover:text-green-500' }}">
            <div class="text-xl">👥</div>
            <p>Antar</p>
        </a>

        <!-- AKUN -->
        <a href="{{ route('profile.edit') }}"
           class="py-2 {{ request()->routeIs('profile.*') ? 'text-green-500' : 'text-gray-500 hover:text-green-500' }}">
            <div class="text-xl">👤</div>
            <p>Akun</p>
        </a>

    </div>

</div>

</body>
</html>