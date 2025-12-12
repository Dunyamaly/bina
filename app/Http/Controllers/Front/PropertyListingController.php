<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PropertyListing;
use Illuminate\Http\Request;

class PropertyListingController extends Controller
{
    // 1. Front – bütün elanlar
    public function index()
    {
        $listings = PropertyListing::with('user', 'category')
            ->where('status', 'active')
            ->where('user_id', auth()->id()) // yalnız sahibin elanları
            ->latest()
            ->paginate(12);

        return view('front.property_listing.index', compact('listings'));
    }

    // 2. Tək elanın səhifəsi
    public function show($id)
    {
        $listing = PropertyListing::with('user', 'category')->findOrFail($id);
        return view('front.property_listing.show', compact('listing'));
    }

    // 3. User öz elanlarını görür
    public function userIndex()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Xahiş edirik daxil olun.');
        }

        $listings = PropertyListing::where('user_id', auth()->id())
            ->latest()->get();

        return view('front.property_listing.user_index', compact('listings'));
    }

    // 4. User create form
    public function userCreate()
    {
        $categories = Category::all();

        $user = auth()->user();
        $agency = $user->agency; // agentliyi alırıq

        return view('front.property_listing.create', compact('categories', 'agency'));
    }



    // 5. Store
    public function store(Request $request)
    {
        // Validasiya
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'agency_or_user' => 'nullable|in:user,agency',
        ]);

        $user = auth()->user();

        // Agentlik seçimi: əgər formda "agency" seçilib və istifadəçinin agentliyi varsa
        $agencyId = null;
        if ($request->agency_or_user === 'agency' && $user->agency) {
            $agencyId = $user->agency->id;
        }

        // Şəkilləri yüklə
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('property_images', 'public');
            }
        }

        // Elanı yaradın
        PropertyListing::create([
            'user_id' => $user->id,
            'agency_id' => $agencyId, // indi form seçiminə uyğun
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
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
            'images' => $images,
            'contact_phone' => $request->contact_phone,
            'status' => 'active',
        ]);

        return redirect()->route('front.property_listing.index')
            ->with('success', 'Elan uğurla əlavə edildi!');
    }


// Edit
    public function edit($id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('front.property_listing.edit', compact('listing', 'categories'));
    }

// Update
    public function update(Request $request, $id)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $listing->update([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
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
            'has_furniture' => $request->has_furniture ? true : false,
            'has_internet' => $request->has_internet ? true : false,
            'has_heating' => $request->has_heating ? true : false,
            'has_conditioner' => $request->has_conditioner ? true : false,
            'has_parking' => $request->has_parking ? true : false,
            'contact_phone' => $request->contact_phone,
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

        return redirect()->route('front.property_listing.index')->with('success', 'Elan yeniləndi!');
    }

// Şəkil silmək
    public function deleteImage($id, $imageIndex)
    {
        $listing = PropertyListing::findOrFail($id);

        if ($listing->user_id !== auth()->id()) {
            abort(403);
        }

        $images = $listing->images ?? [];

        if (isset($images[$imageIndex])) {
            // Faylı storage-dan sil
            if (\Storage::exists('public/' . $images[$imageIndex])) {
                \Storage::delete('public/' . $images[$imageIndex]);
            }

            unset($images[$imageIndex]);
            $listing->images = array_values($images); // JSON serialize üçün
            $listing->save();
        }

        return back()->with('success', 'Şəkil silindi!');
    }


    // 9. Elan statusunu dəyiş
    public function toggleStatus($id)
    {
        $listing = PropertyListing::findOrFail($id);

        $listing->status = $listing->status === 'active' ? 'inactive' : 'active';
        $listing->save();

        return back()->with('success', 'Status dəyişdirildi.');
    }

    // 10. Sil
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
