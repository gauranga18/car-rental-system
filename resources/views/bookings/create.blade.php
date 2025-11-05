@extends('layouts.main')

@section('title', 'Book ' . $car->brand . ' ' . $car->model)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('cars.show', $car) }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to car details
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Book Your Car</h1>
            <p class="text-gray-100">{{ $car->brand }} {{ $car->model }}</p>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Car Summary -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Car Details</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Model</span>
                            <span class="font-semibold">{{ $car->brand }} {{ $car->model }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Year</span>
                            <span class="font-semibold">{{ $car->year }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Transmission</span>
                            <span class="font-semibold">{{ $car->transmission }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Fuel Type</span>
                            <span class="font-semibold">{{ $car->fuel_type }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-3">
                            <span class="text-gray-600">Price per Day</span>
                            <span class="font-bold text-blue-600 text-xl">${{ number_format($car->price_per_day, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Pricing Calculator -->
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Price Calculator</h2>
                    <div id="price-calculator" class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Days</span>
                            <span id="days-count" class="font-semibold">0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Daily Rate</span>
                            <span class="font-semibold">${{ number_format($car->price_per_day, 2) }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-3">
                            <span class="text-gray-900 font-semibold">Total Price</span>
                            <span id="total-price" class="font-bold text-blue-600 text-2xl">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <form method="POST" action="{{ route('bookings.store', $car) }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input 
                            type="date" 
                            id="start_date" 
                            name="start_date" 
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('start_date') }}"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('start_date') border-red-500 @enderror"
                        >
                        @error('start_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                        <input 
                            type="date" 
                            id="end_date" 
                            name="end_date" 
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            value="{{ old('end_date') }}"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('end_date') border-red-500 @enderror"
                        >
                        @error('end_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <div class="flex">
                        <svg class="w-5 h-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm text-yellow-700">
                            Please ensure you have a valid driver's license and meet the minimum age requirement.
                        </p>
                    </div>
                </div>

                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        required
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        I agree to the <a href="#" class="text-blue-600 hover:text-blue-800">terms and conditions</a>
                    </label>
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all transform hover:scale-105"
                >
                    Confirm Booking
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const daysCount = document.getElementById('days-count');
    const totalPrice = document.getElementById('total-price');
    const pricePerDay = {{ $car->price_per_day }};

    function calculatePrice() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);

        if (startDate && endDate && endDate > startDate) {
            const diffTime = Math.abs(endDate - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const total = diffDays * pricePerDay;

            daysCount.textContent = diffDays;
            totalPrice.textContent = '$' + total.toFixed(2);
        } else {
            daysCount.textContent = '0';
            totalPrice.textContent = '$0.00';
        }
    }

    startDateInput.addEventListener('change', function() {
        const minEndDate = new Date(this.value);
        minEndDate.setDate(minEndDate.getDate() + 1);
        endDateInput.min = minEndDate.toISOString().split('T')[0];
        calculatePrice();
    });

    endDateInput.addEventListener('change', calculatePrice);
</script>
@endpush
@endsection
