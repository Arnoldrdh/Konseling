{{-- @extends('layouts.user')

@section('title', 'Paket Konseling')

@section('content')
<main class="pt-24 pb-16 container mx-auto px-4 md:px-8">
  <!-- Breadcrumb -->
  <div class="text-sm text-gray-600 mb-8">
    <a href="{{ route('dashboard') }}" class="hover:text-green-600">Home</a> /
    <span class="text-green-600">Paket Konseling</span>
  </div>

  <!-- Page Header -->
  <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">
    Layanan Kami
  </h1>
  <div class="w-20 h-1 bg-green-500 mb-12"></div>

  <!-- Services Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <!-- Chat Counseling -->
        <div class="service-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="image-container">
                <img
                    src="{{ asset('images/chat-counseling.jpg') }}"
                    alt="Konseling Via Chat"
                    class="service-image"
                    onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'"
                />
            </div>
            <div class="p-6 md:p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">
                    Konseling Via Chat
                </h2>
                <div class="flex items-center mb-6">
                    <span class="price-strike mr-3">Rp 80.000</span>
                    <span class="text-2xl font-bold text-green-600">Rp 50.000</span>
                </div>
                <p class="text-gray-600 mb-6">
                    Layanan konseling melalui chat dengan konselor profesional. Cocok
                    untuk Anda yang lebih nyaman berkomunikasi secara tertulis.
                </p>
                <a
                    href="{{ route('user.counseling.index') }}"
                    href="#"
                    class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-full transition duration-300"
                >
                    Hubungi Kami
                </a>
            </div>
        </div>

        <!-- Video Counseling -->
        <div class="service-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
            <div class="image-container">
                <img
                    src="{{ asset('images/video-counseling.jpg') }}"
                    alt="Konseling Via Video"
                    class="service-image"
                    onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1585620385456-4759f9b5c7d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'"
                />
            </div>
            <div class="p-6 md:p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">
                    Konseling Via Gmeet/Zoom
                </h2>
                <div class="flex items-center mb-6">
                    <span class="price-strike mr-3">Rp 120.000</span>
                    <span class="text-2xl font-bold text-green-600">Rp 100.000</span>
                </div>
                <p class="text-gray-600 mb-6">
                    Konseling tatap muka virtual melalui platform Gmeet atau Zoom.
                    Interaksi lebih personal dengan konselor profesional.
                </p>
                <a
                    href="{{ route('user.counseling.index') }}"
                    href="#"
                    class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-full transition duration-300"
                >
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Manfaat Konseling Online Section (Ditengah) -->
    <div class="mt-16 max-w-4xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">
            Manfaat Konseling Online
        </h2>
        
        <div class="bg-green-50 rounded-xl p-8 md:p-12 shadow-inner">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-green-500 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Akses dari Mana Saja</h3>
                    <p class="text-gray-600">Anda bisa mengakses layanan dari rumah atau tempat nyaman lainnya.</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-green-500 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Waktu Fleksibel</h3>
                    <p class="text-gray-600">Pilih waktu konseling yang sesuai dengan jadwal Anda.</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-green-500 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Privasi Terjaga</h3>
                    <p class="text-gray-600">Konseling dilakukan secara privat dan kerahasiaan dijamin.</p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection --}}


@extends('layouts.user')

@section('title', 'Paket Konseling')

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-16 rounded-xl mb-12">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Pilih Paket Konseling Anda</h1>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto">
                Temukan layanan konseling online yang sesuai dengan kebutuhan Anda
            </p>
        </div>
    </div>

    <!-- Breadcrumb Improved -->
    <nav class="text-sm mb-8 px-4" aria-label="Breadcrumb">
        <ol class="list-none p-0 inline-flex">
            <li class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 transition">Home</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Paket Konseling</span>
            </li>
        </ol>
    </nav>

    <!-- Pricing Plans -->
    <div class="max-w-7xl mx-auto mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Chat Counseling -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-[1.02] transition duration-300">
                <div class="relative h-48 bg-gradient-to-r from-blue-50 to-indigo-50">
                    <img src="{{ asset('images/chat-counseling.jpg') }}" alt="Konseling Via Chat" 
                         class="w-full h-full object-cover opacity-90"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent h-20"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full">POPULER</span>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Konseling Via Chat</h2>
                        <div class="text-right">
                            <span class="block text-sm text-gray-500 line-through">Rp 80.000</span>
                            <span class="text-2xl font-bold text-blue-600">Rp 50.000</span>
                            <span class="block text-xs text-gray-500">per sesi</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">
                        Layanan konseling melalui chat dengan konselor profesional. Cocok untuk Anda yang lebih nyaman berkomunikasi secara tertulis.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Durasi 60 menit</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Akses 24 jam setelah pembayaran</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Dokumentasi percakapan</span>
                        </li>
                    </ul>
                    <a href="{{ route('user.counseling.index') }}" 
                       class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-3 px-6 rounded-lg transition">
                        Pilih Paket Ini
                    </a>
                </div>
            </div>

            <!-- Video Counseling -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-[1.02] transition duration-300">
                <div class="relative h-48 bg-gradient-to-r from-purple-50 to-indigo-50">
                    <img src="{{ asset('images/video-counseling.jpg') }}" alt="Konseling Via Zoom" 
                         class="w-full h-full object-cover opacity-90"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1585620385456-4759f9b5c7d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent h-20"></div>
                </div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Konseling Via Zoom</h2>
                        <div class="text-right">
                            <span class="block text-sm text-gray-500 line-through">Rp 120.000</span>
                            <span class="text-2xl font-bold text-purple-600">Rp 100.000</span>
                            <span class="block text-xs text-gray-500">per sesi</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">
                        Konseling tatap muka virtual melalui platform Zoom atau Google Meet. Interaksi lebih personal dengan konselor profesional.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Durasi 60 menit</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Jadwal fleksibel</span>
                        </li>
                        {{-- <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Rekaman sesi (opsional)</span>
                        </li> --}}
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-gray-700">Laporan sesi konseling</span>
                        </li>
                    </ul>
                    <a href="{{ route('user.counseling.index') }}" 
                       class="block w-full bg-purple-600 hover:bg-purple-700 text-white text-center font-semibold py-3 px-6 rounded-lg transition">
                        Pilih Paket Ini
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="max-w-4xl mx-auto mb-16">
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Keunggulan Konseling Online</h2>
            <div class="w-20 h-1 bg-blue-500 mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                <div class="text-blue-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-center mb-2">Akses dari Mana Saja</h3>
                <p class="text-gray-600 text-center">Anda bisa mengakses layanan dari rumah atau tempat nyaman lainnya tanpa perlu bepergian.</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                <div class="text-blue-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-center mb-2">Waktu Fleksibel</h3>
                <p class="text-gray-600 text-center">Pilih waktu konseling yang sesuai dengan jadwal Anda, termasuk layanan setelah jam kerja.</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                <div class="text-blue-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-center mb-2">Privasi Terjaga</h3>
                <p class="text-gray-600 text-center">Konseling dilakukan secara privat dan kerahasiaan dijamin dengan protokol keamanan ketat.</p>
            </div>
        </div>
    </div>

    <!-- Testimonial Section -->
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden mb-16">
        <div class="md:flex">
            <div class="md:w-1/3 bg-gradient-to-b from-blue-500 to-indigo-600 p-8 flex items-center justify-center">
                <div class="text-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    <h3 class="text-xl font-bold mb-2">Apa Kata Mereka?</h3>
                    <p class="text-blue-100">Pengalaman klien kami</p>
                </div>
            </div>
            <div class="md:w-2/3 p-8">
                <div class="flex items-start mb-6">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Testimoni" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <div class="flex items-center mb-1">
                            <span class="font-semibold mr-2">Sarah Wijaya</span>
                            <div class="flex text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">"Konseling via chat sangat membantu saya yang malu untuk bertatap muka langsung. Konselornya sangat memahami dan responsif."</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Testimoni" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <div class="flex items-center mb-1">
                            <span class="font-semibold mr-2">Budi Santoso</span>
                            <div class="flex text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">"Sesi video konseling sangat membantu masalah hubungan saya. Konselornya profesional dan memberikan solusi praktis."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden mb-16">
        <div class="p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pertanyaan Umum</h2>
            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-4">
                    <button class="flex justify-between items-center w-full text-left">
                        <span class="font-medium text-gray-800">Bagaimana cara memulai konseling?</span>
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="mt-2 text-gray-600">
                        Setelah memilih paket, Anda akan diarahkan ke halaman pembayaran. Setelah pembayaran berhasil, Anda bisa langsung memulai konseling sesuai jadwal yang ditentukan.
                    </div>
                </div>
                <div class="border-b border-gray-200 pb-4">
                    <button class="flex justify-between items-center w-full text-left">
                        <span class="font-medium text-gray-800">Apakah sesi konseling bersifat rahasia?</span>
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="mt-2 text-gray-600">
                        Ya, semua sesi konseling bersifat rahasia. Kami menjamin kerahasiaan informasi Anda sesuai dengan kode etik profesional.
                    </div>
                </div>
                <div class="border-b border-gray-200 pb-4">
                    <button class="flex justify-between items-center w-full text-left">
                        <span class="font-medium text-gray-800">Bisakah saya mengganti konselor?</span>
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="mt-2 text-gray-600">
                        Anda bisa meminta untuk mengganti konselor jika merasa tidak cocok. Kami akan mengupayakan konselor alternatif yang sesuai dengan kebutuhan Anda.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Final CTA -->
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Siap Memulai Perjalanan Kesehatan Mental Anda?</h2>
        <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
            Pilih paket konseling yang sesuai dan dapatkan bantuan profesional sekarang juga
        </p>
        <a href="#pricing" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition">
            Lihat Paket Konseling
        </a>
    </div>
</main>
@endsection