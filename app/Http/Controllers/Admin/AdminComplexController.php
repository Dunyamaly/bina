<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complex;
use App\Models\Metro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminComplexController extends Controller
{
    // Siyahı
    public function index()
    {
        $complexes = Complex::with('metros')->paginate(15);
        return view('admin.complex.index', compact('complexes'));
    }

    // YENİ Kompleks Yarat
    public function store(Request $request)
    {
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Xüsusiyyətlər
        if (isset($data['features'])) {
            $data['features'] = array_filter($data['features']);
        }

        // ŞƏKİL YÜKLƏNİR
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('complex', 'public');
        }

        $complex = Complex::create($data);

        // Metro əlaqəsi
        if (isset($data['metros'])) {
            $complex->metros()->sync($data['metros']);
        }

        return redirect()->route('admin.complex.index')
            ->with('success', 'Kompleks uğurla yaradıldı.');
    }

    // REDAKTƏ ET
    public function edit($id)
    {
        $complex = Complex::findOrFail($id);
        $metros = Metro::all();
        return view('admin.complex.edit', compact('complex', 'metros'));
    }

    // YENİLƏ
    public function update(Request $request, $id)
    {
        $complex = Complex::findOrFail($id);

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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Xüsusiyyətlər
        if (isset($data['features'])) {
            $data['features'] = array_filter($data['features']);
        }

        // Şəkil dəyişdirilirsə
        if ($request->hasFile('image')) {

            // Köhnə şəkil silinsin
            if ($complex->image && Storage::disk('public')->exists($complex->image)) {
                Storage::disk('public')->delete($complex->image);
            }

            // Yeni şəkil yüklə
            $data['image'] = $request->file('image')
                ->store('complex', 'public');
        }

        $complex->update($data);

        // Metro əlaqəsi
        if (isset($data['metros'])) {
            $complex->metros()->sync($data['metros']);
        } else {
            $complex->metros()->detach();
        }

        return redirect()->route('admin.complex.index')
            ->with('success', 'Kompleks uğurla yeniləndi.');
    }

    // SİL
    public function destroy($id)
    {
        $complex = Complex::findOrFail($id);

        // şəkil varsa sil
        if ($complex->image && Storage::disk('public')->exists($complex->image)) {
            Storage::disk('public')->delete($complex->image);
        }

        $complex->metros()->detach();
        $complex->delete();

        return redirect()->route('admin.complex.index')
            ->with('success', 'Kompleks uğurla silindi.');
    }
}
