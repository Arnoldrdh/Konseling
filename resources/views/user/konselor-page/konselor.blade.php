{{-- @extends('layouts.user')

@section('title', 'Konselor')

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-white text-gray-800">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-2">
        <a href="{{ route('dashboard') }}" class="hover:underline">Home</a> /
        <span class="text-gray-600">Konselor</span>
    </div>

    <!-- Judul Halaman -->
    <h1 class="text-3xl font-bold mb-10">Konselor Kami</h1>

    <!-- Daftar Konselor -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
        @foreach($counselors as $counselor)
        <div class="bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center space-x-6">
                <img
                    src="{{ $counselor->photo_url ?? asset('images/default-profile.png') }}"
                    alt="Konselor {{ $counselor->name }}"
                    class="w-24 h-24 md:w-28 md:h-28 rounded-full object-cover border-2 border-gray-300"
                    onerror="this.onerror=null;this.src='https://via.placeholder.com/150'"
                />
                <div>
                    <h2 class="text-lg md:text-xl font-bold mb-1">Konselor {{ $counselor->name }}</h2>
                    <p class="text-gray-700 text-sm md:text-base leading-relaxed">
                        {{ $counselor->deskripsi ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($counselors->hasPages())
    <div class="mt-8">
        {{ $counselors->links() }}
    </div>
    @endif

    <!-- Ajukan Menjadi Konselor -->
    <div class="mt-16 text-center">
        <p class="text-gray-700 mb-3 text-base md:text-lg">Tertarik bergabung menjadi konselor kami?</p>
        <a href="{{ route('user.request.create') }}"
           class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg shadow hover:bg-green-700 transition">
            Ajukan Menjadi Konselor
        </a>
    </div>
</main>
@endsection --}}



@extends('layouts.user')

@section('title', 'Konselor Profesional')

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12 rounded-xl mb-10">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Temukan Konselor Profesional</h1>
            <p class="text-blue-100 max-w-2xl mx-auto text-lg">
                Berkomunikasi dengan ahli kesehatan mental berpengalaman yang siap membantu Anda
            </p>
        </div>
    </div>

    <!-- Breadcrumb Improved -->
    <nav class="text-sm mb-6 px-4" aria-label="Breadcrumb">
        <ol class="list-none p-0 inline-flex">
            <li class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 transition">Home</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Konselor</span>
            </li>
        </ol>
    </nav>

    <!-- Search and Filter -->
    <div class="max-w-4xl mx-auto mb-10">
        <div class="bg-white p-4 rounded-xl shadow-sm">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" placeholder="Cari konselor..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <svg class="absolute left-3 top-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>Filter Spesialisasi</option>
                    <option>Keluarga</option>
                    <option>Remaja</option>
                    <option>Stres</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Daftar Konselor -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
        @foreach($counselors as $counselor)
        <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-transform duration-300 hover:-translate-y-1">
            <div class="p-6">
                <div class="flex flex-col items-center text-center mb-4">
                    <img
                        src="{{ $counselor->photo_url ?? asset('images/default-profile.png') }}"
                        alt="Konselor {{ $counselor->name }}"
                        class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md mb-4"
                        onerror="this.onerror=null;this.src='https://via.placeholder.com/150'"
                    />
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-1">Konselor {{ $counselor->name }}</h2>
                        <span class="inline-block bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full mb-2">
                            {{ $counselor->specialization ?? 'Psikolog Umum' }}
                        </span>
                        <div class="flex justify-center space-x-1 text-yellow-400 mb-3">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="text-gray-500 text-xs">(24)</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 text-sm text-center mb-5 line-clamp-3">
                    {{ $counselor->deskripsi ?? 'Konselor profesional dengan pengalaman membantu klien menghadapi berbagai tantangan mental dan emosional.' }}
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $counselor->experience ?? '5' }}+ tahun
                    </span>
                    <a href="{{ route('user.counselors.show', $counselor->id) }}" 
                       class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                        Lihat Profil
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($counselors->hasPages())
    <div class="mt-12 flex justify-center">
        <nav class="flex items-center space-x-2">
            <a href="#" class="px-4 py-2 border rounded-lg text-blue-600 border-blue-600 hover:bg-blue-50">
                Previous
            </a>
            <a href="#" class="px-4 py-2 rounded-lg bg-blue-600 text-white">1</a>
            <a href="#" class="px-4 py-2 rounded-lg hover:bg-gray-100">2</a>
            <a href="#" class="px-4 py-2 rounded-lg hover:bg-gray-100">3</a>
            <a href="#" class="px-4 py-2 border rounded-lg text-blue-600 border-blue-600 hover:bg-blue-50">
                Next
            </a>
        </nav>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="mt-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl p-8 text-white max-w-4xl mx-auto">
        <div class="text-center">
            <h3 class="text-2xl font-bold mb-3">Tertarik Bergabung Menjadi Konselor?</h3>
            <p class="text-blue-100 mb-6 max-w-2xl mx-auto">
                Bergabunglah dengan tim profesional kami dan bantu lebih banyak orang menemukan keseimbangan mental
            </p>
            <a href="{{ route('user.request.create') }}"
               class="inline-block bg-white text-blue-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold shadow-md transition">
                Ajukan Sekarang
            </a>
        </div>
    </div>
</main>
@endsection