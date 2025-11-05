@extends('layouts.main')

@section('title', 'Booking Confirmation')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Success Header -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-8 text-center">
            <div class="flex justify-center mb-4">
                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Booking Confirmed!</h1>
            <p class="text-green-100">Your car rental has been successfully booked.</p>
        </div>

        <div class="p-8">
            <!-- Booking Details -->
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Booking Details</h2>
            
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Booking ID</p>
                        <p class="text-lg font-bold text-gray-900">#{{ $booking->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                            @if($booking->status == 'confirmed') bg-green-100 text-green-800
                            @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status == 'completed') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Car Information -->
            <h3 class="text-xl font-bold text-gray-900 mb-4">Car Information</h3>
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Car Model</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->car->brand }} {{ $booking->car->model }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Year</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->car->year }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Transmission</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->car->transmission }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Fuel Type</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->car->fuel_type }}</p>
                    </div>
                </div>
            </div>

            <!-- Rental Period -->
            <h3 class="text-xl font-bold text-gray-900 mb-4">Rental Period</h3>
            <div class="bg-white border-2 border-gray-200 rounded-xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Start Date</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">End Date</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->end_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Duration</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->days }} {{ $booking->days == 1 ? 'Day' : 'Days' }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <h3 class="text-xl font-bold text-gray-900 mb-4">Payment Summary</h3>
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl p-6 mb-8">
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span>Daily Rate</span>
                        <span>${{ number_format($booking->car->price_per_day, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Number of Days</span>
                        <span>{{ $booking->days }}</span>
                    </div>
                    <div class="border-t border-white/30 pt-3 flex justify-between items-center">
                        <span class="text-xl font-semibold">Total Amount</span>
                        <span class="text-3xl font-bold">${{ number_format($booking->total_price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded mb-8">
                <h4 class="font-bold text-blue-900 mb-2">Important Information</h4>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>• Please bring a valid driver's license and ID for pickup</li>
                    <li>• Arrive 15 minutes before your pickup time</li>
                    <li>• Full tank of fuel is provided and should be returned the same</li>
                    <li>• Contact us at info@carrental.com for any changes</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('bookings.index') }}" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center px-6 py-3 rounded-full font-semibold hover:shadow-lg transition-all transform hover:scale-105">
                    View All Bookings
                </a>
                <a href="{{ route('cars.index') }}" class="flex-1 border-2 border-blue-600 text-blue-600 text-center px-6 py-3 rounded-full font-semibold hover:bg-blue-50 transition-all">
                    Browse More Cars
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
