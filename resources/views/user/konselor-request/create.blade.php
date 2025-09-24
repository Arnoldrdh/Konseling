@extends('layouts.user')


@section('title', 'Daftar Konselor')
@section('hide_footer',true)

@section('content')
<div class="max-w-xl mx-auto p-4 bg-white shadow rounded">
    <h2 class="text-xl font-semibold mb-4">Form Pengajuan Menjadi Konselor</h2>

    @if(session('info'))
        <div class="bg-yellow-100 text-yellow-700 p-2 rounded mb-4">
            {{ session('info') }}
        </div>
    @endif

    @if(session('succes'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('succes') }}
        </div>
    @endif

    @if(!$hasPendingRequest)
        <form action="{{ route('user.request.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Alasan Pengajuan</label>
                <textarea name="alasan" class="w-full border p-2 rounded" required>{{ old('alasan') }}</textarea>
                @error('alasan') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Upload Berkas Pendukung (PDF/JPG/PNG, max 2MB)</label>
                <input type="file" name="berkas_pendukung" class="w-full border p-2 rounded" required>
                @error('berkas_pendukung') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Kirim Permintaan
            </button>
        </form>
    @endif

    <!-- Request History Section -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-3">Riwayat Pengajuan</h3>
        
        @if($requests->isEmpty())
            <p class="text-gray-500">Belum ada riwayat pengajuan.</p>
        @else
            <div class="space-y-4">
                @foreach($requests as $req)
                <div class="border p-4 rounded @if($req->status === 'pending') bg-yellow-50 @elseif($req->status === 'accepted') bg-green-50 @else bg-red-50 @endif">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium">Tanggal: {{ $req->created_at->format('d M Y H:i') }}</p>
                            <p class="text-sm">Status: 
                                <span class="@if($req->status === 'pending') text-yellow-600 @elseif($req->status === 'accepted') text-green-600 @else text-red-600 @endif font-medium">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </p>
                        </div>
                        @if($req->status === 'rejected')
                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Ditolak</span>
                        @elseif($req->status === 'accepted')
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Disetujui</span>
                        @else
                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Menunggu</span>
                        @endif
                    </div>
                    <div class="mt-2">
                        <p class="text-sm"><span class="font-medium">Alasan:</span> {{ $req->alasan }}</p>
                    </div>
                    @if($req->berkas_pendukung)
                    <div class="mt-2">
                        <p class="text-sm font-medium">Berkas:</p>
                        <a href="{{ asset('storage/'.$req->berkas_pendukung) }}" target="_blank" class="text-blue-600 hover:underline text-sm">
                            Lihat Berkas
                        </a>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection