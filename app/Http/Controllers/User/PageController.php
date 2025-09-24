<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function artikel()
    {
        return view('user.artikel-page.artikel');
    }

    public function about()
    {
        return view('user.about');
    }

    public function konselor()
    {
        return view('user.konselor');
    }

    public function paketKonseling()
    {
        return view('user.paket-konseling');
    }
}
