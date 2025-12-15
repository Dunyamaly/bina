<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PropertyListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyListingController extends Controller
{
    public function index()
    {
        $listings = PropertyListing::with('user', 'category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('front.property_listing.index', compact('listings'));
    }

    public function show($id)
    {
        $listing = PropertyListing::with('category')->findOrFail($id);

        $relatedListings = PropertyListing::where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->take(5)
            ->get();

        return view('front.listing.show', compact('listing', 'relatedListings'));
    }

    public function showDetail($id)
    {
        $listing = PropertyListing::with('category')->findOrFail($id);

        $relatedListings = PropertyListing::where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->where('status', 'active')
            ->take(6)
            ->get();

        $latestListings = PropertyListing::where('id', '!=', $listing->id)
            ->where('status', 'active')
            ->latest()
            ->take(12)
            ->get();

        $listingCount = PropertyListing::where('status', 'active')->count();

        return view('front.property_listing.detail', compact(
            'listing',
            'relatedListings',
            'latestListings',
            'listingCount'
        ));
    }

    public function userCreate()
    {
        $categories = Category::all();

        $user = auth()->user();
        $agency = $user->agency;

        return view('front.property_listing.create', compact('categories', 'agency'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'property_type' => 'nullable|string',
            'rooms' => 'nullable|integer',
            'area' => 'nullable|integer',
            'floor' => 'nullable|integer',
            'total_floors' => 'nullable|integer',
            'repair_status' => 'nullable|string',
            'price' => 'nullable|integer',
            'price_type' => 'nullable|string',
            'city' => 'nullable|string',
            'region' => 'nullable|string',
            'address' => 'nullable|string',
            'metro' => 'nullable|string',
            'map_link' => 'nullable|url|max:255',
            'has_furniture' => 'nullable|boolean',
            'has_internet' => 'nullable|boolean',
            'has_heating' => 'nullable|boolean',
            'has_conditioner' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'contact_phone' => 'nullable|string',
            'agency_or_user' => 'nullable|in:user,agency',
            'images.*' => 'nullable|image',
        ]);

        $data['agency_id'] = null;
        if (
            isset($data['agency_or_user']) &&
            $data['agency_or_user'] === 'agency' &&
            $user->agency
        ) {
            $data['agency_id'] = $user->agency->id;
        }

        unset($data['agency_or_user']);

        $data['has_furniture'] = $request->boolean('has_furniture');
        $data['has_internet'] = $request->boolean('has_internet');
        $data['has_heating'] = $request->boolean('has_heating');
        $data['has_conditioner'] = $request->boolean('has_conditioner');
        $data['has_parking'] = $request->boolean('has_parking');

        $data['images'] = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $data['images'][] = $image->store('property_images', 'public');
            }
        }

        $data['user_id'] = $user->id;
        $data['status'] = 'active';

        PropertyListing::create($data);

        return redirect()->route('front.property_listing.index')
            ->with('success', 'Elan uğurla əlavə edildi!');
    }

    public function edit($id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('front.property_listing.edit', compact('listing', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'property_type' => 'nullable|string',
            'rooms' => 'nullable|integer',
            'area' => 'nullable|integer',
            'floor' => 'nullable|integer',
            'total_floors' => 'nullable|integer',
            'repair_status' => 'nullable|string',
            'price' => 'nullable|integer',
            'price_type' => 'nullable|string',
            'city' => 'nullable|string',
            'region' => 'nullable|string',
            'address' => 'nullable|string',
            'metro' => 'nullable|string',
            'map_link' => 'nullable|url|max:255',
            'contact_phone' => 'nullable|string',
            'has_furniture' => 'nullable|boolean',
            'has_internet' => 'nullable|boolean',
            'has_heating' => 'nullable|boolean',
            'has_conditioner' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'images.*' => 'nullable|image',
        ]);

        $data['has_furniture'] = $request->boolean('has_furniture');
        $data['has_internet'] = $request->boolean('has_internet');
        $data['has_heating'] = $request->boolean('has_heating');
        $data['has_conditioner'] = $request->boolean('has_conditioner');
        $data['has_parking'] = $request->boolean('has_parking');

        if ($request->hasFile('images')) {
            $images = $listing->images ?? [];

            foreach ($request->file('images') as $image) {
                $images[] = $image->store('property_images', 'public');
            }

            $data['images'] = $images;
        }

        $listing->update($data);

        return redirect()
            ->route('front.property_listing.index')
            ->with('success', 'Elan yeniləndi!');
    }

    public function deleteImage($id, $imageIndex)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $images = $listing->images ?? [];
        if (isset($images[$imageIndex])) {
            if (Storage::exists('public/' . $images[$imageIndex])) {
                Storage::delete('public/' . $images[$imageIndex]);
            }
            unset($images[$imageIndex]);
            $listing->images = array_values($images);
            $listing->save();
        }
        return back()->with('success', 'Şəkil silindi!');
    }

    public function toggleStatus($id)
    {
        $listing = PropertyListing::findOrFail($id);

        $listing->status = $listing->status === 'active' ? 'inactive' : 'active';
        $listing->save();

        return back()->with('success', 'Status dəyişdirildi.');
    }

    public function destroy($id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $listing->delete();

        return redirect()->route('front.property_listing.index');
    }
}
