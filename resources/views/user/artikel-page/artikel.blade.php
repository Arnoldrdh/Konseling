{{-- @extends('layouts.user')

@section('title', 'Artikel')

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-white text-gray-800">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-2">
        <a href="{{ route('dashboard') }}" class="hover:underline">Home</a> /
        <span class="text-gray-600">Artikel</span>
    </div>

    <!-- Judul Halaman -->
    <h1 class="text-3xl font-bold mb-8">Artikel</h1>

    <!-- Daftar Artikel (Frontend Static) -->
    <div class="space-y-8 max-w-5xl mx-auto">

        <!-- Artikel 1 -->
        <div class="flex items-start space-x-6">
            <img src="https://cdn-icons-png.flaticon.com/512/8371/8371452.png" alt="Brain & Chat"
                 class="w-40 h-28 object-contain rounded-lg bg-cyan-300 p-2" />
            <div>
                <h2 class="text-xl font-semibold mb-2">Lorem ipsum dolor sit</h2>
                <p class="text-gray-700 leading-relaxed text-justify">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore
                    eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                    deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>

        <!-- Artikel 2 -->
        <div class="flex items-start space-x-6">
            <img src="https://cdn-icons-png.flaticon.com/512/1995/1995503.png" alt="Head question"
                 class="w-40 h-28 object-contain rounded-lg bg-pink-300 p-2" />
            <div>
                <h2 class="text-xl font-semibold mb-2">Lorem ipsum dolor sit</h2>
                <p class="text-gray-700 leading-relaxed text-justify">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore
                    eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                    deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>

        <!-- Artikel 3 -->
        <div class="flex items-start space-x-6">
            <img src="https://cdn-icons-png.flaticon.com/512/8371/8371453.png" alt="Brain Yellow"
                 class="w-40 h-28 object-contain rounded-lg bg-yellow-300 p-2" />
            <div>
                <h2 class="text-xl font-semibold mb-2">Lorem ipsum dolor sit</h2>
                <p class="text-gray-700 leading-relaxed text-justify">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore
                    eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                    deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>

    </div>
</main>
@endsection --}}

@extends('layouts.user')

@section('title', 'Artikel Kesehatan Mental')

@section('content')
<main class="pt-8 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Breadcrumb Improved -->
    <nav class="text-sm mb-6" aria-label="Breadcrumb">
        <ol class="list-none p-0 inline-flex">
            <li class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 transition">Home</a>
                <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Artikel</span>
            </li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-3">Artikel Kesehatan Mental</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">Temukan wawasan dan tips untuk menjaga kesehatan mental Anda sehari-hari</p>
        
        <!-- Search Bar -->
        <div class="mt-6 max-w-md mx-auto relative">
            <input type="text" placeholder="Cari artikel..." 
                   class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm">
            <button class="absolute right-3 top-3 text-gray-400 hover:text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Article Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
        <!-- Article Card 1 -->
        <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="h-48 bg-gradient-to-r from-cyan-400 to-blue-500 flex items-center justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/8371/8371452.png" alt="Mental Health" 
                     class="h-32 object-contain">
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <span>Kesehatan Mental</span>
                    <span class="mx-2">•</span>
                    <span>5 min read</span>
                </div>
                <h2 class="text-xl font-bold mb-3 text-gray-800 hover:text-blue-600 transition">
                    <a href="#">Memahami Dasar-Dasar Kesehatan Mental</a>
                </h2>
                <p class="text-gray-600 mb-4 line-clamp-3">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...
                </p>
                <div class="flex justify-between items-center">
                    <a href="#" class="text-blue-600 font-medium hover:underline flex items-center">
                        Baca selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <span class="text-xs text-gray-400">2 hari lalu</span>
                </div>
            </div>
        </article>

        <!-- Article Card 2 -->
        <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="h-48 bg-gradient-to-r from-pink-400 to-purple-500 flex items-center justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/1995/1995503.png" alt="Stress Management" 
                     class="h-32 object-contain">
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <span>Manajemen Stres</span>
                    <span class="mx-2">•</span>
                    <span>7 min read</span>
                </div>
                <h2 class="text-xl font-bold mb-3 text-gray-800 hover:text-blue-600 transition">
                    <a href="#">10 Cara Mengelola Stres Sehari-hari</a>
                </h2>
                <p class="text-gray-600 mb-4 line-clamp-3">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...
                </p>
                <div class="flex justify-between items-center">
                    <a href="#" class="text-blue-600 font-medium hover:underline flex items-center">
                        Baca selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <span class="text-xs text-gray-400">1 minggu lalu</span>
                </div>
            </div>
        </article>

        <!-- Article Card 3 -->
        <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="h-48 bg-gradient-to-r from-amber-400 to-orange-500 flex items-center justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/8371/8371453.png" alt="Mindfulness" 
                     class="h-32 object-contain">
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <span>Mindfulness</span>
                    <span class="mx-2">•</span>
                    <span>4 min read</span>
                </div>
                <h2 class="text-xl font-bold mb-3 text-gray-800 hover:text-blue-600 transition">
                    <a href="#">Praktik Mindfulness untuk Pemula</a>
                </h2>
                <p class="text-gray-600 mb-4 line-clamp-3">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...
                </p>
                <div class="flex justify-between items-center">
                    <a href="#" class="text-blue-600 font-medium hover:underline flex items-center">
                        Baca selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <span class="text-xs text-gray-400">3 minggu lalu</span>
                </div>
            </div>
        </article>
    </div>

    <!-- Pagination -->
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

    <!-- Newsletter Subscription -->
    <div class="mt-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl p-8 text-white max-w-4xl mx-auto">
        <div class="md:flex items-center justify-between">
            <div class="md:w-1/2 mb-6 md:mb-0">
                <h3 class="text-2xl font-bold mb-2">Tetap Update dengan Artikel Terbaru</h3>
                <p>Dapatkan artikel terbaru tentang kesehatan mental langsung ke email Anda</p>
            </div>
            <div class="md:w-1/2">
                <form class="flex">
                    <input type="email" placeholder="Alamat email Anda" 
                           class="px-4 py-3 w-full rounded-l-lg focus:outline-none text-gray-800">
                    <button type="submit" 
                            class="bg-blue-800 hover:bg-blue-900 px-6 py-3 rounded-r-lg font-medium transition">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection