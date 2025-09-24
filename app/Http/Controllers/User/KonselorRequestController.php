<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KonselorRequest;
use Illuminate\Support\Facades\Auth;

class KonselorRequestController extends Controller
{
    public function create()
    {
        // Jika user sudah pernah mengajukan dan masih pending, arahkan kembali
        $existing = KonselorRequest::where('user_id', Auth::id())
            ->where('status', KonselorRequest::STATUS_PENDING)
            ->first();

        $requests = KonselorRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.konselor-request.create', [
            'hasPendingRequest' => $existing !== null,
            'requests' => $requests
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'alasan' => 'required|string|max:1000',
            'berkas_pendukung' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // maks 2MB
        ]);

        //simpan file
        $path = $request->file('berkas_pendukung')->store('berkas_pendukung','public');

        KonselorRequest::create([
            'user_id' => Auth::id(),
            'alasan' => $request->alasan,
            'berkas_pendukung' => $path,
            'status' =>KonselorRequest::STATUS_PENDING,
        ]);

        return redirect()->route('dashboard')->with('succes','Permintaan anda telah dikirim!');
    }
}

