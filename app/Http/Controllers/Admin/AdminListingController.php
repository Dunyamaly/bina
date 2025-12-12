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


    // Elanı redaktə etmək üçün form
    public function edit($id)
    {
        $listing = PropertyListing::findOrFail($id);
        $categories = Category::all(); // Blade üçün
        return view('admin.listings.edit', compact('listing', 'categories'));
    }

    // Elanı yeniləmək
    public function update(Request $request, $id)
    {
        $listing = PropertyListing::findOrFail($id);

        $listing->update([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'type' => $request->type, // sale/rent seçimi
            'property_type' => $request->property_type,
            'rooms' => $request->rooms,
            'area' => $request->area,
            'floor' => $request->floor,
            'total_floors' => $request->total_floors,
            'repair_status' => $request->repair_status,
            'price' => $request->price,
            'price_type' => $request->price_type,
            'city' => $request->city,
            'region' => $request->region,
            'address' => $request->address,
            'metro' => $request->metro,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'has_furniture' => $request->has_furniture ? 1 : 0,
            'has_internet' => $request->has_internet ? 1 : 0,
            'has_heating' => $request->has_heating ? 1 : 0,
            'has_conditioner' => $request->has_conditioner ? 1 : 0,
            'has_parking' => $request->has_parking ? 1 : 0,
            'status' => $request->status,
        ]);

        // Yeni şəkillər əlavə et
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

    // Elanın statusunu dəyişmək
    public function toggleStatus($id)
    {
        $listing = PropertyListing::findOrFail($id);
        $listing->status = $listing->status === 'active' ? 'inactive' : 'active';
        $listing->save();

        return back()->with('success', 'Status dəyişdirildi!');
    }

    // Elanı silmək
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

    // Elandan şəkil silmək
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
