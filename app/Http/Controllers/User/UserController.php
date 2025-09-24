<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();
        return view('user.edit-profile', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('user.edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'usia' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            // ✅ Hapus file lama jika ada
            if ($user->photo_path && file_exists(public_path($user->photo_path))) {
                @unlink(public_path($user->photo_path));
            }

            // ✅ Upload file baru
            $filename = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/photos'), $filename);
            $user->photo_path = 'uploads/photos/' . $filename;
        }

        $updateData = $request->only(['name', 'email', 'phone', 'usia']);

        // JANGAN lupakan update photo_path kalau ada file baru
        if ($request->hasFile('photo')) {
            $updateData['photo_path'] = $user->photo_path;
        }

        $user->update($updateData);

        return redirect()->route('user.profile.edit')->with('success', 'Profil berhasil diperbarui');
    }

}
