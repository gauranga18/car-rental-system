<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'brand' => 'Toyota',
                'model' => 'Camry',
                'image' => 'car-images/toyota-camry.jpg',
                'price_per_day' => 45.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Reliable and comfortable sedan perfect for city drives and long journeys.',
            ],
            [
                'brand' => 'Honda',
                'model' => 'Civic',
                'image' => 'car-images/honda-civic.jpg',
                'price_per_day' => 40.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Sporty and fuel-efficient compact car with modern features.',
            ],
            [
                'brand' => 'Tesla',
                'model' => 'Model 3',
                'image' => 'car-images/tesla-model3.jpg',
                'price_per_day' => 95.00,
                'fuel_type' => 'Electric',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2024,
                'is_available' => true,
                'description' => 'Premium electric sedan with autopilot and cutting-edge technology.',
            ],
            [
                'brand' => 'BMW',
                'model' => 'X5',
                'image' => 'car-images/bmw-x5.jpg',
                'price_per_day' => 120.00,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'seats' => 7,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Luxury SUV with spacious interior and powerful performance.',
            ],
            [
                'brand' => 'Mercedes',
                'model' => 'C-Class',
                'image' => 'car-images/mercedes-c-class.jpg',
                'price_per_day' => 110.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Elegant luxury sedan with premium comfort and advanced safety features.',
            ],
            [
                'brand' => 'Ford',
                'model' => 'Mustang',
                'image' => 'car-images/ford-mustang.jpg',
                'price_per_day' => 85.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'seats' => 4,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Iconic American muscle car with thrilling performance.',
            ],
            [
                'brand' => 'Audi',
                'model' => 'A4',
                'image' => 'car-images/audi-a4.jpg',
                'price_per_day' => 75.00,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Sophisticated sedan with quattro all-wheel drive and premium interior.',
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'Tucson',
                'image' => 'car-images/hyundai-tucson.jpg',
                'price_per_day' => 55.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Versatile compact SUV with great value and modern design.',
            ],
            [
                'brand' => 'Mazda',
                'model' => 'CX-5',
                'image' => 'car-images/mazda-cx5.jpg',
                'price_per_day' => 60.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Stylish crossover SUV with excellent handling and fuel efficiency.',
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Golf',
                'image' => 'car-images/vw-golf.jpg',
                'price_per_day' => 50.00,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Classic hatchback with German engineering and practicality.',
            ],
            [
                'brand' => 'Nissan',
                'model' => 'Altima',
                'image' => 'car-images/nissan-altima.jpg',
                'price_per_day' => 42.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Comfortable midsize sedan with spacious cabin and smooth ride.',
            ],
            [
                'brand' => 'Chevrolet',
                'model' => 'Equinox',
                'image' => 'car-images/chevrolet-equinox.jpg',
                'price_per_day' => 58.00,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'seats' => 5,
                'year' => 2023,
                'is_available' => true,
                'description' => 'Family-friendly SUV with plenty of cargo space and comfort.',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
