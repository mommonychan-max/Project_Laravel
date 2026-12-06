<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cambodia Tourism')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <header class="bg-white shadow-sm">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <!-- Logo -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 text-2xl font-bold text-blue-700">

                <!-- Angkor Wat Logo -->
                <img src="https://cdn-icons-png.flaticon.com/128/1/1843.png"
                     alt="Angkor Wat Logo"
                     class="h-10 w-10 object-contain">

                <!-- Website Name -->
                <span>
                    Cambodia<span class="text-orange-500">Tourism</span>
                </span>

            </a>

            <!-- Navigation Links -->
            <div class="hidden items-center gap-8 md:flex">

                <a href="{{ route('home') }}"
                   class="font-medium text-slate-700 hover:text-blue-700">
                    Home
                </a>

                <a href="{{ route('provinces.index') }}"
                   class="font-medium text-slate-700 hover:text-blue-700">
                    Provinces
                </a>

                <a href="{{ route('destinations.index') }}"
                   class="font-medium text-slate-700 hover:text-blue-700">
                    Destinations
                </a>

                <a href="{{ route('about') }}"
                   class="font-medium text-slate-700 hover:text-blue-700">
                    About
                </a>

                <!-- Guest Mode: Login and Register -->
                @guest
                    <a href="{{ route('login') }}"
                       class="font-medium text-slate-700 hover:text-blue-700">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="font-medium text-slate-700 hover:text-blue-700">
                        Register
                    </a>
                @endguest

                <!-- Logged-in User -->
                @auth

                    <!-- Admin -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="font-medium text-blue-600 hover:text-blue-800">
                            Dashboard
                        </a>
                    @else
                        <!-- Client -->
                        <a href="#"
                           class="font-medium text-slate-700 hover:text-blue-700">
                            My Account
                        </a>
                    @endif

                    <!-- Logout -->
                    <form action="{{ route('logout') }}"
                          method="POST"
                          class="inline">
                        @csrf

                        <button type="submit"
                                class="font-medium text-red-600 hover:text-red-800">
                            Logout
                        </button>
                    </form>

                @endauth

                <!-- Explore Button -->
                <a href="{{ route('destinations.index') }}"
                   class="rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-800">
                    Explore Now
                </a>

            </div>

        </nav>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-16 bg-slate-900 py-8 text-white">
        <div class="mx-auto max-w-7xl px-6 text-center">

            <h2 class="flex items-center justify-center gap-2 text-xl font-bold">

                <!-- Footer Logo -->
                <img src="https://cdn-icons-png.flaticon.com/128/1/1843.png"
                     alt="Angkor Wat Logo"
                     class="h-8 w-8 object-contain">

                Cambodia Tourism
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Discover the beauty of the Kingdom of Cambodia.
            </p>

            <p class="mt-5 text-xs text-slate-500">
                © {{ date('Y') }} Cambodia Tourism Guide
            </p>

        </div>
    </footer>

</body>
</html>
