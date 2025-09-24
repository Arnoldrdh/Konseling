<?php

namespace App\Http\Controllers\Konselor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('konselor.edit-profile', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('konselor.edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'usia' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo_path && file_exists(public_path($user->photo_path))) {
                @unlink(public_path($user->photo_path));
            }

            $filename = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads/photos'), $filename);
            $user->photo_path = 'uploads/photos/' . $filename;
        }

        $updateData = $request->only(['name', 'email', 'phone', 'usia', 'deskripsi']);

        if ($request->hasFile('photo')) {
            $updateData['photo_path'] = $user->photo_path;
        }

        $user->update($updateData);

        return redirect()->route('konselor.profile.edit')->with('success', 'Profil berhasil diperbarui');
    }
}

