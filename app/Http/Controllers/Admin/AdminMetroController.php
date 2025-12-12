<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Metro;

class AdminMetroController extends Controller
{
    public function index()
    {
        $metros = Metro::latest()->paginate(20);
        return view('admin.metros.index', compact('metros'));
    }

    public function create()
    {
        return view('admin.metros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Metro::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.metros.index')->with('success', 'Metro əlavə olundu!');
    }

    public function edit($id)
    {
        $metro = Metro::findOrFail($id);
        return view('admin.metros.edit', compact('metro'));
    }

    public function update(Request $request, $id)
    {
        $metro = Metro::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $metro->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.metros.index')->with('success', 'Metro yeniləndi!');
    }

    public function destroy($id)
    {
        $metro = Metro::findOrFail($id);
        $metro->delete();

        return redirect()->route('admin.metros.index')->with('success', 'Metro silindi!');
    }
}
