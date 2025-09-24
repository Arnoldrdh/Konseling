<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\KonselorRequest;
use Illuminate\Support\Facades\Storage;

class AdminKonselorController extends Controller
{
    //daftar konselor yang sudah terdaftar
   public function index()
    {
        
        $konselors = User::where('role', 'konselor')->paginate(10);
        return view('admin.konselors.index', compact('konselors'));
    }


    //daftar konselor yang belum terdaftar
    public function listKonselorRequests()
    {
        $konselors = KonselorRequest::with('user')->where('status', 'pending')->paginate(10);
        return view('admin.request-konselor.index', compact('konselors'));
    }

    public function downloadBerkas($id)
    {
        $konselor = KonselorRequest::findOrFail($id);

        if ($konselor->berkas_pendukung && Storage::disk('public')->exists($konselor->berkas_pendukung)) {
            return Storage::disk('public')->download($konselor->berkas_pendukung);
        }

        return back()->with('error', 'Berkas tidak ditemukan.');
    }

    

   public function changeStatus(Request $request, $id)
   {
        $requestKonselor = KonselorRequest::findOrFail($id);
        $status = $request->input('status');

        if (in_array($status, ['accepted', 'rejected'])) {
            $requestKonselor->status = $status;
            $requestKonselor->save();

            // Kalau accepted, ubah role user jadi 'konselor'
            if ($status === 'accepted') {
                $user = $requestKonselor->user;
                $user->role = 'konselor';
                $user->save();
            }

            return back()->with('success', 'Status berhasil diubah!');
        }

        return back()->with('error', 'Status tidak valid!');
    }



}
