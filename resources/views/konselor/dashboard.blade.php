@extends('layouts.konselor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Welcome Message -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Konselor</h2>
        <p class="text-gray-600">Selamat datang kembali, {{ auth()->user()->name }}</p>
    </div>

    <!-- Two Main Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Jadwal Konseling Hari Ini -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Jadwal Konseling Hari Ini</h3>
            </div>
            <div class="p-6">
                @forelse($todaySchedule as $session)
                    <div class="mb-4 p-4 border rounded-lg hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-800">{{ $session->topik }}</h4>
                                <p class="text-sm text-gray-600">{{ $session->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $session->time_range }} • {{ $session->metode }}
                                </p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($session->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($session->status === 'confirmed') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $session->status_display }}
                            </span>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            @if($session->status === 'pending')
                                <button onclick="confirmSession({{ $session->id }})" 
                                    class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                    Konfirmasi
                                </button>
                                <button onclick="cancelSession({{ $session->id }})"
                                    class="text-xs bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded">
                                    Tolak
                                </button>
                            @elseif($session->status === 'confirmed')
                                <a href="{{ route('konselor.sessions.start', $session->id) }}" 
                                   class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                    Mulai Sesi
                                </a>
                            @endif
                            <a href="{{ route('konselor.sessions.show', $session->id) }}" 
                               class="text-xs bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded">
                                Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p>Tidak ada jadwal hari ini</p>
                    </div>
                @endforelse
                {{-- <a href="{{ route('counselor.schedule') }}" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block"> --}}
                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">
                    Lihat Semua Jadwal →
                </a>
            </div>
        </div>

        <!-- Riwayat Konseling Terakhir -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Riwayat Konseling Terakhir</h3>
            </div>
            <div class="p-6">
                {{-- @forelse($recentSessions as $session)
                    <div class="mb-4 p-4 border rounded-lg hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-800">{{ $session->topik }}</h4>
                                <p class="text-sm text-gray-600">{{ $session->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $session->scheduled_at->format('d M Y') }} • {{ $session->metode }}
                                </p>
                            </div>
                            @if($session->rating)
                                <div class="flex items-center text-yellow-500">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $session->rating)
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 fill-current text-gray-300" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                            @endif
                        </div>
                        @if($session->notes)
                            <div class="mt-2 text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                {{ Str::limit($session->notes, 100) }}
                            </div>
                        @endif
                        <a href="{{ route('counselor.sessions.show', $session->id) }}" 
                           class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">
                            Lihat Detail →
                        </a>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p>Belum ada riwayat konseling</p>
                    </div>
                @endforelse --}}
                {{-- <a href="{{ route('counselor.sessions', ['status' => 'completed']) }}" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block"> --}}
                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-block">
                Lihat Semua Riwayat →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection