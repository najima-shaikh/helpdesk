<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::where('is_active', true)->with('category', 'provider.providerProfile');
        if ($search = $request->string('search')->toString()) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"));
        }
        if ($request->filled('category')) $query->where('category_id', $request->integer('category'));
        if ($request->filled('location')) $query->where('location', 'like', '%'.$request->string('location')->toString().'%');
        if ($request->filled('max_price')) $query->where('starting_price', '<=', (float) $request->input('max_price'));
        $sort = $request->string('sort')->toString();
        $query = match ($sort) {
            'price_low' => $query->orderBy('starting_price'),
            'price_high' => $query->orderByDesc('starting_price'),
            'newest' => $query->latest(),
            default => $query->latest(),
        };
        $services = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        return view('marketplace.index', compact('services', 'categories'));
    }

    public function show(Service $service)
    {
        $service->load('category', 'provider.providerProfile');
        $reviews = $service->provider ? $service->provider->providerBookings()->with('review')->get()->pluck('review')->filter() : collect();
        return view('marketplace.show', compact('service', 'reviews'));
    }
}
