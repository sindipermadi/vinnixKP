<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-white text-gray-900">
        <div class="min-h-screen flex flex-col">

            {{-- Header --}}
            <header class="w-full px-6 md:px-10 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-extrabold tracking-tight">
                        <span class="text-blue-600">VINIX</span><span class="text-yellow-400">7</span>
                    </span>
                </div>

                <nav class="flex items-center gap-6 text-sm font-medium">
                    @if (Route::has('login') && Route::has('register'))
                        @if (request()->routeIs('login'))
                            {{-- Di halaman login: tombol menuju register --}}
                            <a href="{{ route('register') }}" class="hover:underline">
                                Sign Up
                            </a>
                        @elseif (request()->routeIs('register') || request()->routeIs('password.*'))
                            {{-- Di halaman register / forgot password: tombol menuju login --}}
                            <a href="{{ route('login') }}" class="hover:underline">
                                Sign In
                            </a>
                        @else
                            {{-- Default: tampilkan Sign In --}}
                            <a href="{{ route('login') }}" class="hover:underline">
                                Sign In
                            </a>
                        @endif
                    @endif
                </nav>
            </header>

            {{-- Main content --}}
            <main class="flex-1 flex items-stretch">
                {{ $slot }}
            </main>

            {{-- Footer / Copyright --}}
            <footer class="px-6 md:px-10 py-3 text-xs text-gray-400 text-center">
                © {{ date('Y') }} V Workshop. All rights reserved.
            </footer>
        </div>
    </body>
</html>
