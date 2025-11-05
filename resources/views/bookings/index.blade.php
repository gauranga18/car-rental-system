@extends('layouts.main')

@section('title', 'My Bookings')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8 fade-in">My Bookings</h1>

    @if($bookings->count() > 0)
        <div class="space-y-6">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all fade-in">
                    <div class="md:flex">
                        <!-- Car Image -->
                        <div class="md:w-1/3 h-64 md:h-auto bg-gradient-to-br from-gray-200 to-gray-300">
                            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=500" alt="{{ $booking->car->brand }} {{ $booking->car->model }}" class="w-full h-full object-cover">
                        </div>

                        <!-- Booking Details -->
                        <div class="md:w-2/3 p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900 mb-1">
                                        {{ $booking->car->brand }} {{ $booking->car->model }}
                                    </h2>
                                    <p class="text-gray-600">Booking ID: #{{ $booking->id }}</p>
                                </div>
                                <span class="px-4 py-2 rounded-full text-sm font-semibold
                                    @if($booking->status == 'confirmed') bg-green-100 text-green-800
                                    @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status == 'completed') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                <div>
                                    <p class="text-sm text-gray-600">Start Date</p>
                                    <p class="font-semibold text-gray-900">{{ $booking->start_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">End Date</p>
                                    <p class="font-semibold text-gray-900">{{ $booking->end_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Duration</p>
                                    <p class="font-semibold text-gray-900">{{ $booking->days }} Days</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Total Price</p>
                                    <p class="font-bold text-blue-600 text-lg">${{ number_format($booking->total_price, 2) }}</p>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('bookings.show', $booking) }}" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center px-6 py-2 rounded-full font-semibold hover:shadow-lg transition-all transform hover:scale-105">
                                    View Details
                                </a>
                                <a href="{{ route('cars.show', $booking->car) }}" class="flex-1 border-2 border-blue-600 text-blue-600 text-center px-6 py-2 rounded-full font-semibold hover:bg-blue-50 transition-all">
                                    View Car
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">No Bookings Yet</h2>
            <p class="text-gray-600 mb-6">You haven't made any car rental bookings.</p>
            <a href="{{ route('cars.index') }}" class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg transition-all transform hover:scale-105">
                Browse Cars
            </a>
        </div>
    @endif
</div>
@endsection
