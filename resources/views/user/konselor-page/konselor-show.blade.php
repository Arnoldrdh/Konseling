@extends('layouts.user')

@section('title', 'Profil Konselor')

@section('content')
<main class="pt-32 pb-16 px-4 md:px-12 bg-white text-gray-800 max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-4">
        <a href="{{ route('dashboard') }}" class="hover:underline">Home</a> /
        <a href="{{ route('user.counselors.index') }}" class="hover:underline">Konselor</a> /
        <span class="text-gray-600">{{ $counselor->name }}</span>
    </div>

    <!-- Profil Konselor -->
    <div class="bg-gray-100 rounded-lg p-6 shadow">
        <div class="flex flex-col md:flex-row items-center md:items-start">
            <img
                src="{{ $counselor->photo_url ?? asset('images/default-profile.png') }}"
                alt="Foto {{ $counselor->name }}"
                class="w-32 h-32 rounded-full object-cover mb-4 md:mb-0 md:mr-6"
                onerror="this.onerror=null;this.src='https://via.placeholder.com/150'"
            />
            <div>
                <h1 class="text-2xl font-bold mb-2">{{ $counselor->name }}</h1>
                <p class="text-sm text-gray-600 mb-1"><strong>Email:</strong> {{ $counselor->email }}</p>
                <p class="text-sm text-gray-600 mb-1"><strong>No. HP:</strong> {{ $counselor->phone ?? '-' }}</p>
                <p class="text-sm text-gray-600 mb-1"><strong>Usia:</strong> {{ $counselor->usia }}</p>
                <p class="text-sm text-gray-600 mt-4"><strong>Deskripsi:</strong></p>
                <p class="text-gray-800 mt-1">{{ $counselor->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('user.counselors.index') }}"
           class="inline-block text-green-600 hover:text-green-700 text-sm font-medium">
            ← Kembali ke daftar konselor
        </a>
    </div>
</main>
@endsection
