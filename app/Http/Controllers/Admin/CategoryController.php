<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required',
        ]);
        foreach (['sale', 'rent'] as $type) {
            Category::create(['category_name' => $data['category_name'], 'type' => $type]);
        }
        return redirect()->route('admin.categories.index');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'category_name' => 'required',
        ]);

        Category::where('category_name', $category->category_name)
            ->update(['category_name' => $data['category_name']]);

        return redirect()->route('admin.categories.index');

    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        Category::where('category_name', $category->category_name)->delete();

        return redirect()->route('admin.categories.index');

    }
}
