<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('listings')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed', // password sahəsi
        ]);

        $data = $request->only('name', 'email', 'phone');

        // Əgər password doludursa, hash edib update et
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User yeniləndi!');
    }

    public function destroy($id){
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users.index');
    }

    public function listings($id)
    {
        $user = User::findOrFail($id);

        // İstifadəçinin elanları
        $listings = $user->listings()->latest()->paginate(20);

        return view('admin.users.listings', compact('user', 'listings'));
    }

}
