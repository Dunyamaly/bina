<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;

class AdminAgencyController extends Controller
{
    public function index()
    {
        $agencies = Agency::latest()->paginate(15);
        return view('admin.agencies.index', compact('agencies'));
    }

    public function edit($id)
    {
        $agency = Agency::findOrFail($id);
        return view('admin.agencies.edit', compact('agency'));
    }

    public function update(Request $request, $id)
    {
        $agency = Agency::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $agency->logo = $request->file('logo')->store('agency_logos', 'public');
        }

        $agency->update($request->except('logo'));

        return redirect()->route('admin.agencies.index')->with('success', 'Agentlik yeniləndi!');
    }

    public function destroy($id)
    {
        $agency = Agency::findOrFail($id);
        $agency->delete();

        return redirect()->route('admin.agencies.index')->with('success', 'Agentlik silindi!');
    }

    public function toggleStatus($id)
    {
        $agency = Agency::findOrFail($id);

        $agency->is_active = !$agency->is_active;
        $agency->save();

        return back()->with('success', 'Status dəyişdirildi!');
    }

    public function listings($id)
    {
        $agency = Agency::with('listings.user', 'listings.category')->findOrFail($id);

        $listings = $agency->listings()->latest()->paginate(20);

        return view('admin.agencies.listings', compact('agency', 'listings'));
    }

}
