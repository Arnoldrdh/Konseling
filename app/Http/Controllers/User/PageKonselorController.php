<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class PageKonselorController extends Controller
{
    /**
     * Tampilkan daftar konselor ke user.
     */
    public function index()
    {
        $counselors = User::where('role', 'konselor')
            ->paginate(6); // Atur jumlah per halaman sesuai keinginan

        return view('user.konselor-page.konselor', compact('counselors'));
    }

    /**
     * Tampilkan detail profil konselor.
     */
    public function show($id)
    {
        $counselor = User::where('role', 'konselor')->findOrFail($id);

        return view('user.konselor-page.konselor-show', compact('counselor'));
    }
}
