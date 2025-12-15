<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyListing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminListingController extends Controller
{
    public function index()
    {
        $listings = PropertyListing::with(['user', 'agency'])->latest()->paginate(20);
        return view('admin.listings.index', compact('listings'));
    }

    public function edit($id)
    {
        $listing = PropertyListing::findOrFail($id);
        $categories = Category::all(); // Blade üçün
        return view('admin.listings.edit', compact('listing', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $listing = PropertyListing::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
            'type' => 'nullable|string',
            'property_type' => 'nullable|string',
            'rooms' => 'nullable|integer',
            'area' => 'nullable|numeric',
            'floor' => 'nullable|integer',
            'total_floors' => 'nullable|integer',
            'repair_status' => 'nullable|string',
            'price' => 'nullable|numeric',
            'price_type' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'metro' => 'nullable|string|max:255',
            'map_link' => 'nullable|url|max:255',
            'has_furniture' => 'nullable|boolean',
            'has_internet' => 'nullable|boolean',
            'has_heating' => 'nullable|boolean',
            'has_conditioner' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'status' => 'required|string',
        ]);

        $booleanFields = ['has_furniture', 'has_internet', 'has_heating', 'has_conditioner', 'has_parking'];
        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) ? 1 : 0;
        }

        $listing->update($data);

        if ($request->hasFile('images')) {
            $images = $listing->images ?? [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('public/listings');
                $images[] = str_replace('public/', '', $path);
            }
            $listing->images = $images;
            $listing->save();
        }

        return redirect()->route('admin.users.listings', $listing->user_id)
            ->with('success', 'Elan uğurla yeniləndi!');
    }

    public function toggleStatus($id)
    {
        $listing = PropertyListing::findOrFail($id);
        $listing->status = $listing->status === 'active' ? 'inactive' : 'active';
        $listing->save();

        return back()->with('success', 'Status dəyişdirildi!');
    }

    public function destroy($id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->images) {
            foreach ($listing->images as $img) {
                Storage::delete('public/' . $img);
            }
        }

        $listing->delete();
        return back()->with('success', 'Elan silindi!');
    }

    public function deleteImage($id, $imageIndex)
    {
        $listing = PropertyListing::findOrFail($id);
        $images = $listing->images ?? [];

        if (isset($images[$imageIndex])) {
            Storage::delete('public/' . $images[$imageIndex]);
            unset($images[$imageIndex]);
            $listing->images = array_values($images);
            $listing->save();
        }

        return back()->with('success', 'Şəkil silindi!');
    }
}
