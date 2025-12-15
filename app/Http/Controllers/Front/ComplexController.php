<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Complex;
use App\Models\Metro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PropertyListing;

class ComplexController extends Controller
{
    public function index()
    {
        $complexes = Complex::with('metros')->paginate(12);
        return view('front.complex.index', compact('complexes'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->complex) {
            return redirect()->route('front.complex.index')
                ->with('error', 'Siz artıq bir kompleks yaratmısınız.');
        }

        $metros = Metro::all();
        return view('front.complex.create', compact('metros'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->complex) {
            return redirect()->route('front.complex.index')
                ->with('error', 'Siz artıq bir kompleks yaratmısınız.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'mobile1' => 'nullable|string|max:20',
            'mobile2' => 'nullable|string|max:20',
            'mobile3' => 'nullable|string|max:20',
            'credit_conditions' => 'nullable|string',
            'block_count' => 'nullable|integer',
            'floor_count' => 'nullable|integer',
            'iframe' => 'nullable|string',
            'starting_price' => 'nullable|integer',
            'starting_area' => 'nullable|integer',
            'delivery_status' => 'nullable|string|max:255',
            'builder' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'metros' => 'nullable|array',
            'image' => 'nullable|image',
        ]);

        if (isset($data['features'])) {
            $data['features'] = array_filter($data['features']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('complex_images', 'public');
        }

        $complex = $user->complex()->create($data);

        if (isset($data['metros'])) {
            $complex->metros()->sync($data['metros']);
        }

        return redirect()->route('front.complex.index')
            ->with('success', 'Kompleks uğurla yaradıldı.');
    }

    public function edit($id)
    {
        $complex = Complex::findOrFail($id);
        $user = Auth::user();

        if ($complex->user_id !== $user->id) {
            return redirect()->route('front.complex.index')
                ->with('error', 'Bu kompleksi redaktə edə bilməzsiniz.');
        }

        $metros = Metro::all();
        return view('front.complex.edit', compact('complex', 'metros'));
    }

    public function update(Request $request, $id)
    {
        $complex = Complex::findOrFail($id);
        $user = Auth::user();

        if ($complex->user_id !== $user->id) {
            return redirect()->route('front.complex.index')
                ->with('error', 'Bu kompleksi yeniləyə bilməzsiniz.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'mobile1' => 'nullable|string|max:20',
            'mobile2' => 'nullable|string|max:20',
            'mobile3' => 'nullable|string|max:20',
            'credit_conditions' => 'nullable|string',
            'block_count' => 'nullable|integer',
            'floor_count' => 'nullable|integer',
            'iframe' => 'nullable|string',
            'starting_price' => 'nullable|integer',
            'starting_area' => 'nullable|integer',
            'delivery_status' => 'nullable|string|max:255',
            'builder' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'metros' => 'nullable|array',
            'image' => 'nullable|image',
        ]);

        if (isset($data['features'])) {
            $data['features'] = array_filter($data['features']);
        }

        if ($request->hasFile('image')) {
            if ($complex->image && Storage::disk('public')->exists($complex->image)) {
                Storage::disk('public')->delete($complex->image);
            }
            $data['image'] = $request->file('image')->store('complex_images', 'public');
        }

        $complex->update($data);

        if (isset($data['metros'])) {
            $complex->metros()->sync($data['metros']);
        }

        return redirect()->route('front.complex.index')
            ->with('success', 'Kompleks uğurla yeniləndi.');
    }

    public function destroy($id)
    {
        $complex = Complex::findOrFail($id);
        $user = Auth::user();

        if ($complex->user_id !== $user->id) {
            return redirect()->route('front.complex.index')
                ->with('error', 'Bu kompleksi silmək icazəniz yoxdur.');
        }

        if ($complex->image && Storage::disk('public')->exists($complex->image)) {
            Storage::disk('public')->delete($complex->image);
        }

        $complex->metros()->detach();
        $complex->delete();

        return redirect()->route('front.complex.index')
            ->with('success', 'Kompleks uğurla silindi.');
    }

    public function showDetail($id)
    {
        $complex = Complex::with('metros')->findOrFail($id);

        $properties = PropertyListing::latest()->paginate(12);

        return view('front.complex.detail', compact('complex', 'properties'));
    }

}
