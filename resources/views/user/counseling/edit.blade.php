@extends('layouts.user')

@section('title', 'Edit Jadwal Konseling')
@section('hide_footer', true)

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12 rounded-xl mb-8">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-2xl md:text-3xl font-bold mb-3">Edit Jadwal Konseling</h1>
            <p class="text-blue-100 text-lg">
                Perbarui detail sesi konseling Anda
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
                <a href="{{ route('user.jadwal-konseling') }}" class="text-blue-600 hover:text-blue-800 transition">Jadwal Konseling</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Edit Jadwal</span>
            </li>
        </ol>
    </nav>

    <!-- Form Container -->
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-sm font-medium text-red-800">Ada {{ $errors->count() }} kesalahan yang perlu diperbaiki</h3>
                    </div>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('user.counseling.update', $schedule->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Counseling Info -->
                <div class="flex items-start space-x-4 bg-blue-50 p-4 rounded-lg">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-800">Detail Jadwal</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ \Carbon\Carbon::parse($schedule->tanggal)->translatedFormat('l, d F Y') }} • 
                            {{ $schedule->jam_mulai }} - {{ $schedule->jam_akhir }} WIB
                        </p>
                        <p class="text-sm text-gray-600">
                            Konselor: {{ $schedule->konselor->name }}
                        </p>
                    </div>
                </div>

                <!-- Topic Input -->
                <div>
                    <label for="topik" class="block text-sm font-medium text-gray-700 mb-2">
                        Topik Konseling
                    </label>
                    <input type="text" id="topik" name="topik" value="{{ old('topik', $schedule->topik) }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Masukkan topik konseling Anda" required>
                </div>

                <!-- Media Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Media Konseling
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center space-x-3 p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="media" value="chat" class="h-4 w-4 text-blue-600 focus:ring-blue-500" {{ $schedule->media == 'chat' ? 'checked' : '' }}>
                            <div>
                                <span class="block font-medium text-gray-800">Chat</span>
                                <span class="block text-sm text-gray-500">Via aplikasi chat</span>
                            </div>
                        </label>
                        <label class="flex items-center space-x-3 p-4 border rounded-lg cursor-pointer hover:border-blue-500 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="media" value="zoom" class="h-4 w-4 text-blue-600 focus:ring-blue-500" {{ $schedule->media == 'zoom' ? 'checked' : '' }}>
                            <div>
                                <span class="block font-medium text-gray-800">Video Call</span>
                                <span class="block text-sm text-gray-500">Via Zoom/Google Meet</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between pt-4">
                    <a href="{{ route('user.jadwal-konseling') }}" 
                       class="flex items-center text-blue-600 hover:text-blue-800 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Jadwal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                        Simpan Perubahan
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('styles')
<style>
    [type="radio"]:checked {
        background-image: none;
    }
</style>
@endpush