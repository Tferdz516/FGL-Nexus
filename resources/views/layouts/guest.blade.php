<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'FGL Nexus') - FGL Nexus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-100 font-sans antialiased dark:bg-gray-900">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
        <div class="mb-8 flex items-center gap-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-indigo-600 text-sm font-bold text-white">
                FN
            </div>
            <span class="text-xl font-semibold text-gray-900 dark:text-gray-100">FGL Nexus</span>
        </div>

        <div class="w-full max-w-sm">
            @yield('content')
        </div>
    </div>
</body>
</html>
