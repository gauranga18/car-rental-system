<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::where('is_available', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', compact('featuredCars'));
    }
}
