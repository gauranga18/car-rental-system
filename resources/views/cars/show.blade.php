@extends('layouts.main')

@section('title', $car->brand . ' ' . $car->model . ' - Car Rental System')

@section('content')
<!-- Car Details -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('cars.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to all cars
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Car Image -->
        <div class="fade-in">
            <div class="bg-gradient-to-br from-gray-200 to-gray-300 rounded-2xl overflow-hidden shadow-2xl h-96 relative">
                <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover">
                @if($car->is_available)
                    <span class="absolute top-6 right-6 bg-green-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                        Available Now
                    </span>
                @else
                    <span class="absolute top-6 right-6 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                        Currently Booked
                    </span>
                @endif
            </div>
        </div>

        <!-- Car Info -->
        <div class="fade-in">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $car->brand }} {{ $car->model }}</h1>
            <p class="text-gray-600 text-lg mb-8">{{ $car->description }}</p>

            <!-- Price -->
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-2xl mb-8">
                <div class="flex items-baseline">
                    <span class="text-5xl font-bold text-blue-600">${{ number_format($car->price_per_day, 0) }}</span>
                    <span class="text-2xl text-gray-600 ml-2">/ day</span>
                </div>
            </div>

            <!-- Specifications -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-2">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="text-gray-500 text-sm">Seats</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $car->seats }} People</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-2">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="text-gray-500 text-sm">Transmission</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $car->transmission }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-2">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                        <span class="text-gray-500 text-sm">Fuel Type</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $car->fuel_type }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-2">
                        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-gray-500 text-sm">Year</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $car->year }}</p>
                </div>
            </div>

            <!-- Book Now Button -->
            @if($car->is_available)
                @auth
                    <a href="{{ route('bookings.create', $car) }}" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all transform hover:scale-105">
                        Book This Car Now
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all transform hover:scale-105">
                        Login to Book
                    </a>
                @endauth
            @else
                <button disabled class="block w-full bg-gray-400 text-white text-center px-8 py-4 rounded-full text-lg font-semibold cursor-not-allowed">
                    Currently Unavailable
                </button>
            @endif
        </div>
    </div>

    <!-- Features -->
    <div class="mt-16 fade-in">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Features & Benefits</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start space-x-4 p-6 bg-white rounded-xl shadow-md">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Fully Insured</h3>
                    <p class="text-gray-600 text-sm">Comprehensive insurance coverage included</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-6 bg-white rounded-xl shadow-md">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Flexible Hours</h3>
                    <p class="text-gray-600 text-sm">24/7 pickup and drop-off available</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-6 bg-white rounded-xl shadow-md">
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Clean & Serviced</h3>
                    <p class="text-gray-600 text-sm">Professionally cleaned and maintained</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
