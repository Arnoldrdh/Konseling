@extends('layouts.user')

@section('title', 'Jadwal Konseling Saya')
@section('hide_footer', true)

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12 rounded-xl mb-8">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-2xl md:text-3xl font-bold mb-3">Jadwal Konseling Saya</h1>
            <p class="text-blue-100 text-lg">
                Lihat dan kelola semua janji konseling Anda
            </p>
        </div>
    </div>

    <!-- Breadcrumb -->
    <nav class="text-sm mb-8 px-4" aria-label="Breadcrumb">
        <ol class="list-none p-0 inline-flex">
            <li class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 transition">Home</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Jadwal Konseling</span>
            </li>
        </ol>
    </nav>

    <!-- Schedule List -->
    <div class="max-w-4xl mx-auto">
        @forelse ($schedules as $schedule)
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6 hover:shadow-lg transition">
            <div class="p-6 md:p-8">
                <!-- Schedule Header -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($schedule->waktu_mulai)->translatedFormat('l, d F Y') }}
                        </h3>
                        <p class="text-gray-600">
                            {{ \Carbon\Carbon::parse($schedule->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->waktu_selesai)->format('H:i') }} WIB
                        </p>
                    </div>
                    <div class="mt-2 md:mt-0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($schedule->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($schedule->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($schedule->status === 'canceled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($schedule->status) }}
                        </span>
                    </div>
                </div>

                <!-- Schedule Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Konselor</p>
                        <p class="font-medium text-gray-800">
                            {{ $schedule->konselor->name }}
                            @if($schedule->konselor->phone)
                                <span class="text-gray-500 text-sm ml-2">({{ $schedule->konselor->phone }})</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Media Konseling</p>
                        <p class="font-medium text-gray-800 flex items-center">
                            @if($schedule->media === 'zoom')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M22 16.25V14.5C22 13.1 20.9 12 19.5 12H17V7.75C17 6.2 15.8 5 14.25 5H7.75C6.2 5 5 6.2 5 7.75V16.25C5 17.8 6.2 19 7.75 19H14.25C15.8 19 17 17.8 17 16.25V15H19.5C20.9 15 22 13.9 22 12.5V10.75C22 9.2 20.8 8 19.25 8H17V7.5C17 6.1 18.1 5 19.5 5H21V3H19.5C17 3 15 5 15 7.5V16.5C15 19 17 21 19.5 21H21V19H19.5C18.1 19 17 17.9 17 16.5V16H19.25C20.8 16 22 14.8 22 13.25Z"/>
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19.2 13.4a7.7 7.7 0 0 1-1.4 2.1l1.5 1.5a10 10 0 0 0 1.7-2.3l-1.8-1.3zM6.8 10.6a7.7 7.7 0 0 1 1.4-2.1L6.7 7A10 10 0 0 0 5 9.3l1.8 1.3zM12 4a8 8 0 0 1 8 8h2a10 10 0 0 0-10-10v2zm0 16a8 8 0 0 1-8-8H2a10 10 0 0 0 10 10v-2zm-8-8a8 8 0 0 1 8-8V2a10 10 0 0 0-10 10h2zm16 0a8 8 0 0 1-8 8v2a10 10 0 0 0 10-10h-2z"/>
                                </svg>
                            @endif
                            {{ ucfirst($schedule->media) }}
                        </p>
                    </div>
                </div>

                <!-- Topic -->
                <div class="mb-4">
                    <p class="text-sm text-gray-500">Topik Konseling</p>
                    <p class="text-gray-800">{{ $schedule->topik }}</p>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                    <div class="text-sm text-gray-500">
                        Dibuat: {{ $schedule->created_at->diffForHumans() }}
                    </div>
                    <div class="space-x-3">
                        <a href="{{ route('user.counseling.edit', $schedule->id) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-md overflow-hidden p-8 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="text-lg font-medium text-gray-700 mb-2">Belum ada jadwal konseling</h3>
            <p class="text-gray-500 mb-4">Anda belum membuat janji konseling</p>
            <a href="{{ route('user.counseling.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition">
                Buat Janji Konseling
            </a>
        </div>
        @endforelse
    </div>
</main>
@endsection