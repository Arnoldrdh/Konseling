<aside id="sidebar" class="w-64 bg-white shadow-lg h-screen sticky top-0 transform md:transform-none transition-transform duration-300 ease-in-out z-20 hidden md:block">
    <div class="p-4">
        <div class="flex items-center space-x-2 mb-8">
            <div class="bg-blue-100 p-2 rounded-full">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <span class="font-semibold">Menu Konselor</span>
        </div>
        <nav>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('konselor.dashboard') }}" class="flex items-center space-x-2 p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('konselor.schedule') }}" class="flex items-center space-x-2 p-2 hover:bg-gray-100 rounded-lg transition">
                    {{-- <a href="#" class="flex items-center space-x-2 p-2 hover:bg-gray-100 rounded-lg transition"> --}}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Jadwal Konseling</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('konselor.sessions', ['status' => 'completed']) }}" class="flex items-center space-x-2 p-2 hover:bg-gray-100 rounded-lg transition">
                    {{-- <a href="" class="flex items-center space-x-2 p-2 hover:bg-gray-100 rounded-lg transition"> --}}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Riwayat Konseling</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>