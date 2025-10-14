<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SkyLine Airways - {{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .airline-bg {
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #60a5fa 100%);
                position: relative;
                overflow: hidden;
            }
            
            .airline-bg::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: 
                    radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
            }
            
            .cloud {
                position: absolute;
                background: rgba(255,255,255,0.1);
                border-radius: 50px;
                animation: float 20s infinite linear;
            }
            
            .cloud:before {
                content: '';
                position: absolute;
                background: rgba(255,255,255,0.1);
                border-radius: 50px;
            }
            
            .cloud1 {
                width: 100px;
                height: 40px;
                top: 20%;
                left: -100px;
            }
            
            .cloud1:before {
                width: 50px;
                height: 50px;
                top: -25px;
                left: 10px;
            }
            
            .cloud2 {
                width: 80px;
                height: 30px;
                top: 60%;
                left: -80px;
                animation-delay: -10s;
            }
            
            .cloud2:before {
                width: 40px;
                height: 40px;
                top: -20px;
                left: 15px;
            }
            
            @keyframes float {
                0% { transform: translateX(-100px); }
                100% { transform: translateX(calc(100vw + 100px)); }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen airline-bg flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative">
            <!-- Animated clouds -->
            <div class="cloud cloud1"></div>
            <div class="cloud cloud2"></div>
            
            <!-- Logo section -->
            <div class="mb-8">
                <a href="/" wire:navigate class="flex flex-col items-center">
                    <x-application-logo class="w-32 h-16 text-white mb-2" />
                    <h1 class="text-white text-2xl font-bold tracking-wide">SkyLine Airways</h1>
                    <p class="text-blue-100 text-sm mt-1">Your Journey Begins Here</p>
                </a>
            </div>

            <!-- Auth form container -->
            <div class="w-full sm:max-w-md px-6 py-8 bg-white/95 backdrop-blur-sm shadow-2xl overflow-hidden rounded-2xl border border-white/20 relative z-10">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Welcome Aboard</h2>
                    <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-blue-600 mx-auto rounded-full"></div>
                </div>
                
                {{ $slot }}
                
                <!-- Footer -->
                <div class="mt-6 pt-4 border-t border-gray-200 text-center">
                    <p class="text-xs text-gray-500">
                        © {{ date('Y') }} SkyLine Airways. Fly with confidence.
                    </p>
                </div>
            </div>
            
            <!-- Bottom decoration -->
            <div class="mt-8 text-center">
                <p class="text-white/80 text-sm">
                    Connecting destinations worldwide since 2024
                </p>
            </div>
        </div>
    </body>
</html>
