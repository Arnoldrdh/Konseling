<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Kiri: Judul & Label -->
            <div class="flex items-center">
                <h1 class="text-xl font-bold text-gray-800">Platform Konseling</h1>
                <span class="ml-4 px-3 py-1 bg-red-100 text-red-800 text-sm rounded-full">Admin</span>
            </div>

            <!-- Kanan: Nama, Avatar, Dropdown -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">{{ auth()->user()->name }}</span>

                <!-- Dropdown -->
                <div class="relative">
                    <button id="admin-menu-btn" class="flex items-center space-x-1 focus:outline-none">
                        @if (auth()->user()->photo_path)
                            <img src="{{ auth()->user()->photo_url }}" class="w-8 h-8 rounded-full border border-red-400" />
                        @else
                            <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <svg class="ml-1 w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Menu Dropdown -->
                    <div id="admin-menu"
                         class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100">
                        <a href="{{ route('admin.profile.show') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                        <a href="{{ route('admin.profile.edit') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
