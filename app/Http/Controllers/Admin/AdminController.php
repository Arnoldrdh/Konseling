<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Menampilkan profil admin
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    // Form edit profil admin
    public function editProfile()
    {
        $user = auth()->user();
        return view('admin.edit-profile', compact('user'));
    }

    // Update profil admin
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'usia' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Hapus foto lama jika ada dan upload baru
        if ($request->hasFile('photo')) {
            if ($user->photo_path && file_exists(public_path($user->photo_path))) {
                unlink(public_path($user->photo_path));
            }

            $filename = time() . '_' . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/photos'), $filename);
            $user->photo_path = 'uploads/photos/' . $filename;
        }

        $user->update($request->only(['name', 'email', 'phone', 'usia']));

        return redirect()->route('admin.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
