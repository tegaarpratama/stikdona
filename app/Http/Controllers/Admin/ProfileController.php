<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email' => 'required|string|email|max:255|unique:admins,email,' . $admin->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'department' => $request->department,
            'position' => $request->position,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($admin->image) {
                Storage::disk('public')->delete($admin->image);
            }
            // Store new image
            $path = $request->file('image')->store('profile_photos', 'public');
            $data['image'] = $path;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
