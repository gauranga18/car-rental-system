<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Car Rental System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex">
            <!-- Left Side - Image/Branding -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-500 relative">
                <div class="absolute inset-0 bg-black opacity-20"></div>
                <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1920'); background-size: cover; background-position: center; opacity: 0.3;"></div>
                <div class="relative z-10 flex flex-col justify-center items-center text-white px-12">
                    <h1 class="text-5xl font-bold mb-4">🚗 CarRental</h1>
                    <p class="text-xl text-center text-gray-100 max-w-md">Your trusted partner for premium car rentals. Drive with confidence.</p>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12 bg-gray-50">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center lg:hidden">
                        <a href="{{ route('home') }}" class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            🚗 CarRental
                        </a>
                    </div>

                    <div class="bg-white shadow-2xl rounded-2xl px-8 py-10">
                        {{ $slot }}
                    </div>

                    <div class="mt-6 text-center">
                        <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                            ← Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
