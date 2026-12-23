<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->take(12)->get();
        $services = Service::where('is_active', true)->with('category', 'provider.providerProfile')->latest()->take(8)->get();
        $providers = User::where('role', 'provider')->with(['providerProfile', 'providerBookings'])->whereHas('providerProfile', fn ($q) => $q->where('is_verified', true))->take(6)->get();
        $reviews = Review::with('provider', 'customer')->latest()->take(6)->get();
        return view('home', compact('categories', 'services', 'providers', 'reviews'));
    }
}
