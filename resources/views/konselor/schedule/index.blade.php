@extends('layouts.konselor')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold mb-4">Semua Jadwal Konseling</h2>

    @forelse ($schedules as $schedule)
        <div class="p-4 mb-4 bg-white rounded shadow hover:bg-gray-50 transition">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="font-medium text-gray-800">{{ $schedule->topik }}</h4>
                    <p class="text-sm text-gray-600">{{ $schedule->user->name }} • 
                        {{ $schedule->waktu_mulai->format('d M Y H:i') }} - 
                        {{ $schedule->waktu_selesai->format('H:i') }}
                    </p>
                    <span class="inline-block text-xs px-2 py-1 rounded 
                        @if($schedule->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($schedule->status == 'confirmed') bg-blue-100 text-blue-800
                        @elseif($schedule->status == 'in_progress') bg-green-100 text-green-800
                        @elseif($schedule->status == 'completed') bg-gray-100 text-gray-800
                        @elseif($schedule->status == 'cancelled') bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($schedule->status) }}
                    </span>
                </div>
                <a href="{{ route('konselor.sessions.show', $schedule->id) }}"
                   class="text-sm text-blue-600 hover:text-blue-800">Lihat Detail →</a>
            </div>
        </div>
    @empty
        <p class="text-gray-500 text-center">Belum ada jadwal konseling.</p>
    @endforelse
</div>
@endsection
