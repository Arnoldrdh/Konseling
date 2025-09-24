@extends('layouts.user')

@section('title', 'Form Konseling')
@section('hide_footer', true)

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12 rounded-xl mb-8">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-2xl md:text-3xl font-bold mb-3">Lengkapi Detail Konseling</h1>
            <p class="text-blue-100 text-lg">
                Lengkapi informasi untuk memulai sesi konseling Anda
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
                <a href="{{ route('user.counseling.index') }}" class="text-blue-600 hover:text-blue-800 transition">Pilih Konselor</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Form Konseling</span>
            </li>
        </ol>
    </nav>

    <!-- Form Container -->
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="bg-blue-100 p-3 rounded-full mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Detail Konseling</h2>
                    <p class="text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }} • {{ $konselor->name }}
                    </p>
                </div>
            </div>

            <form action="{{ route('user.counseling.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="konselor_id" value="{{ $konselor_id }}">
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                <!-- Time Slot Selection -->
                <div>
                    <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Jam Konseling
                    </label>
                    <select id="jam_mulai" name="jam_mulai" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @foreach($availableSlots as $slot)
                            <option value="{{ $slot['start'] }}" {{ $slot['booked'] ? 'disabled' : '' }}
                                    class="{{ $slot['booked'] ? 'text-gray-400' : 'text-gray-800' }}">
                                {{ $slot['start'] }} - {{ $slot['end'] }} 
                                @if($slot['booked']) (sudah dipesan) @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Durasi setiap sesi: 60 menit
                    </p>
                </div>

                <!-- Topic Input -->
                <div>
                    <label for="topik" class="block text-sm font-medium text-gray-700 mb-2">
                        Topik Konseling
                    </label>
                    <input type="text" id="topik" name="topik" required
                           placeholder="Contoh: Masalah hubungan, kecemasan, dll."
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <!-- Media Selection -->
                <div>
                    <label for="media" class="block text-sm font-medium text-gray-700 mb-2">
                        Media Konseling
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center space-x-3 p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="media" value="chat" class="h-4 w-4 text-blue-600 focus:ring-blue-500" checked>
                            <div>
                                <span class="block font-medium text-gray-800">Chat</span>
                                <span class="block text-sm text-gray-500">Via aplikasi chat</span>
                            </div>
                        </label>
                        <label class="flex items-center space-x-3 p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="media" value="zoom" class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="block font-medium text-gray-800">Video Call</span>
                                <span class="block text-sm text-gray-500">Via Zoom/Google Meet</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Counselor Info -->
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mt-0.5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">
                                <span class="font-semibold">Konselor Anda:</span> {{ $konselor->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Spesialisasi: {{ $konselor->specialization ?? 'Umum' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                    Ajukan Konseling
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</main>
@endsection

@push('styles')
<style>
    select option:disabled {
        color: #9ca3af;
        background-color: #f3f4f6;
    }
    
    select option {
        padding: 8px;
    }
    
    [type="radio"]:checked {
        background-image: none;
    }
</style>
@endpush