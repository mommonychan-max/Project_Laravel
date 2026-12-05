
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Cambodia Tourism</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white">

            <div class="border-b border-slate-700 px-6 py-6">
                <h1 class="text-xl font-bold">
                    Cambodia Tourism
                </h1>

                <p class="mt-1 text-sm text-slate-400">
                    Admin Panel
                </p>
            </div>

            <nav class="space-y-2 px-4 py-6">

                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium">
                    Dashboard
                </a>

                <a href="{{ route('admin.provinces.index') }}"
   class="block rounded-lg px-4 py-3 text-slate-700 hover:bg-slate-100">
    Provinces
</a>

                <a href="{{ route('admin.destinations.index') }}"
   class="block rounded-lg px-4 py-3 text-slate-700 hover:bg-slate-100">
    Destinations
</a>
                <a href="{{ route('home') }}"
                   class="block rounded-lg px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    View Website
                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <div class="flex-1">

            <!-- Top Header -->
            <header class="flex items-center justify-between bg-white px-8 py-5 shadow-sm">

                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('page-heading', 'Dashboard')
                </h2>

                <span class="text-sm text-gray-500">
                    Admin Panel
                </span>

            </header>

            <!-- Page Content -->
            <main class="p-8">

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
