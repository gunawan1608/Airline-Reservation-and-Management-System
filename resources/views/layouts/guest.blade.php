<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Aviation Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Inter'] antialiased">
        <div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-blue-600 flex flex-col justify-center items-center px-4 relative overflow-hidden">
            <!-- Subtle Aviation Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-20 left-10 text-6xl text-white transform rotate-12">✈</div>
                <div class="absolute top-40 right-20 text-4xl text-white transform -rotate-45">✈</div>
                <div class="absolute bottom-32 left-1/4 text-5xl text-white transform rotate-45">✈</div>
                <div class="absolute bottom-20 right-10 text-3xl text-white transform -rotate-12">✈</div>
            </div>

            <!-- Airline Logo Section -->
            <div class="mb-8 text-center relative z-10">
                <div class="mb-4">
                    <div class="text-4xl text-white mb-2">✈</div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">SkyLine Airways</h1>
                <p class="text-sm text-blue-100">Premium Aviation Portal</p>
            </div>

            <!-- Auth Card -->
            <div class="w-full max-w-md bg-white rounded-xl shadow-2xl p-8 relative z-10">
                {{ $slot }}
            </div>
            
            <!-- Footer -->
            <div class="mt-6 text-center relative z-10">
                <p class="text-blue-100 text-xs">© 2025 SkyLine Airways. All rights reserved.</p>
            </div>
        </div>
    </body>
</html>
