@extends('layouts.konselor')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="mb-4">
        <h2 class="text-2xl font-semibold">Riwayat Konseling</h2>
        <p class="text-gray-600">Status: <span class="font-medium">{{ ucfirst($status) }}</span></p>
    </div>

    @forelse ($sessions as $session)
        <div class="p-4 mb-4 bg-white rounded shadow hover:bg-gray-50 transition">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="font-medium text-gray-800">{{ $session->topik }}</h4>
                    <p class="text-sm text-gray-600">{{ $session->user->name }} • 
                        {{ $session->waktu_mulai->format('d M Y H:i') }} - 
                        {{ $session->waktu_selesai->format('H:i') }}
                    </p>
                </div>
                <a href="{{ route('konselor.sessions.show', $session->id) }}"
                   class="text-sm text-blue-600 hover:text-blue-800">Lihat Detail →</a>
            </div>
        </div>
    @empty
        <div class="text-center text-gray-500">
            <p>Tidak ada sesi konseling dengan status <strong>{{ $status }}</strong>.</p>
        </div>
    @endforelse
</div>
@endsection
