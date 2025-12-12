<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PropertyListing;
use App\Models\Complex;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $latestListings = PropertyListing::where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $listingCount = PropertyListing::where('status', 'active')->count();

        // ⭐ Burada kompleksləri əlavə edirik
        $complexes = Complex::with('metros')->latest()->take(6)->get();

        return view(
            'front.home.index',
            compact(
                'categories',
                'latestListings',
                'listingCount',
                'complexes'
            )
        );
    }

    public function login()
    {
        return view('front.login.index');
    }
}
