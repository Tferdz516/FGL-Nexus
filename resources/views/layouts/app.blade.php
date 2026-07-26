<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'FGL Nexus') - FGL Nexus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-100 font-sans antialiased">
    <div class="min-h-screen" x-data="{ sidebarOpen: false }">

        <x-layout.sidebar />

        <div class="lg:pl-64 flex flex-col min-h-screen">
            <x-layout.navbar />

            <main class="flex-1">
                <div class="py-6 px-4 sm:px-6 lg:px-8">
                    @hasSection('header')
                        <div class="mb-6">
                            @yield('header')
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700 border border-green-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-gray-200 bg-white py-4 px-4 sm:px-6 lg:px-8">
                <p class="text-xs text-gray-400">
                    &copy; {{ date('Y') }} FGL Nexus &middot; Marina Operations Module
                </p>
            </footer>
        </div>
    </div>
</body>
</html>
