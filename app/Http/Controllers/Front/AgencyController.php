<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agency;
use App\Models\PropertyListing;

class AgencyController extends Controller
{
    public function index()
    {
        // agentlikləri sonuncu yaradılanlardan başlayaraq çəkirik və hər birinin elan sayını hesablayırıq
        $agencies = Agency::withCount('listings')->latest()->get();

        // login olmuş istifadəçinin agentliyi varsa, onu tapırıq
        $myAgency = null;
        if (auth()->check()) {
            $myAgency = Agency::where('user_id', auth()->id())->first();
        }

        return view('front.agencies.index', compact('agencies', 'myAgency'));
    }


    public function edit($id)
    {
        $agency = Agency::findOrFail($id);

        if ($agency->user_id !== auth()->id()) {
            abort(403);
        }

        return view('front.agencies.edit', compact('agency'));
    }

    public function update(Request $request, $id)
    {
        $agency = Agency::findOrFail($id);

        if ($agency->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('agency_logos', 'public');
            $agency->update(['logo' => $newLogo]);
        }

        $agency->update($request->except('logo'));

        return redirect()->route('front.agencies.index')->with('success', 'Agentlik yeniləndi!');
    }


    public function destroy($id)
    {
        $agency = Agency::findOrFail($id);

        if ($agency->user_id !== auth()->id()) {
            abort(403);
        }

        $agency->delete();

        return redirect()->route('front.agencies.index')->with('success', 'Agentlik silindi!');
    }

    public function create()
    {
        // Əgər artıq agentlik yaradıbsa create səhifəsinə girmək olmaz
        if (Agency::where('user_id', auth()->id())->exists()) {
            return redirect()->route('front.agencies.index')
                ->with('error', 'Siz artıq agentlik yaratmısınız.');
        }

        return view('front.agencies.create');
    }

    public function store(Request $request)
    {
        if (Agency::where('user_id', auth()->id())->exists()){
            return redirect()->route('front.agencies.index')
                ->with('error', 'Siz artıq agentlik yaratmısınız.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:agencies,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logo = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('agency_logos', 'public');
        }

        Agency::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'description' => $request->description,
            'logo' => $logo,
        ]);

        return redirect()->route('front.agencies.index')->with('success', 'Yeni agentlik yaradıldı!');
    }

}
