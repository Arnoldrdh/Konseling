 @extends('layouts.konselor')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold mb-4">Detail Sesi Konseling</h2>

    <div class="bg-white rounded shadow p-6 space-y-4">
        <div>
            <h4 class="text-lg font-medium text-gray-800">{{ $schedule->topik }}</h4>
            <p class="text-sm text-gray-600">{{ $schedule->waktu_mulai->format('d M Y H:i') }} - {{ $schedule->waktu_selesai->format('H:i') }}</p>
        </div>

        <div>
            <h5 class="font-semibold text-gray-700">Media</h5>
            <p class="text-sm text-gray-600 capitalize">{{ $schedule->media }}</p>
        </div>

        <div>
            <h5 class="font-semibold text-gray-700">Pengguna</h5>
            <p class="text-sm text-gray-600">{{ $schedule->user->name }} ({{ $schedule->user->email }})</p>
        </div>

        <div>
            <h5 class="font-semibold text-gray-700">Status</h5>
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

        @if($schedule->catatan)
        <div>
            <h5 class="font-semibold text-gray-700">Catatan</h5>
            <p class="text-sm text-gray-600">{{ $schedule->catatan }}</p>
        </div>
        @endif

        @if($schedule->rating)
        <div>
            <h5 class="font-semibold text-gray-700">Rating</h5>
            <div class="flex items-center text-yellow-500">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $schedule->rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                    </svg>
                @endfor
            </div>
        </div>
        @endif

        <a href="{{ route('konselor.schedule') }}" class="inline-block mt-6 text-sm text-blue-600 hover:underline">
            ← Kembali ke Jadwal
        </a>
    </div>
</div>
@endsection
