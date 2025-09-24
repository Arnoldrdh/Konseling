<nav class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="text-2xl font-bold">
      <span class="bg-gradient-to-r from-green-500 to-blue-500 bg-clip-text text-transparent">
        T<span class="text-yellow-500">e</span>m<span class="text-pink-500">a</span>n<span class="text-purple-500">A</span>n<span class="text-red-500">m</span>u
      </span>
    </a>

    <!-- Menu navigasi (desktop) -->
    <div class="hidden md:flex space-x-6 items-center">
      <a href="{{ route(auth()->user()->role . '.dashboard') }}"
        class="{{ request()->routeIs(auth()->user()->role . '.dashboard') ? 'text-green-600 font-semibold' : 'text-gray-600' }}">
        Beranda
      </a>

      <a href="{{ route('user.paket-konseling') }}"
        class="{{ request()->routeIs('user.paket-konseling') ? 'text-green-600 font-semibold' : 'text-gray-600' }} hover:text-green-600">
        Paket Konseling
      </a>

      <a href="{{ route('user.artikel') }}"
        class="{{ request()->routeIs('user.artikel') ? 'text-green-600 font-semibold' : 'text-gray-600' }} hover:text-green-600">
        Artikel
      </a>

      <a href="{{ route('user.counselors.index') }}"
        class="{{ request()->routeIs('user.counselors.*') ? 'text-green-600 font-semibold' : 'text-gray-600' }} hover:text-green-600">
        Konselor
      </a>

      <a href="{{ route('user.about') }}"
        class="{{ request()->routeIs('user.about') ? 'text-green-600 font-semibold' : 'text-gray-600' }} hover:text-green-600">
        Tentang Kami
      </a>


      <!-- Dropdown Profil -->
      <div class="relative ml-4">
        <button id="user-menu-button" class="flex items-center focus:outline-none" aria-expanded="false" aria-haspopup="true">
          <img class="w-10 h-10 rounded-full border-2 border-green-500" src="{{ Auth::user()->photo_url }}" />
          <svg class="ml-1 w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Dropdown Menu -->
        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100">
          <a href="{{ route('user.profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profile</a>
          <a href="{{ route('user.jadwal-konseling') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Jadwal Konseling Saya</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Logout</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Tombol burger (mobile) -->
    <div class="md:hidden flex items-center">
      <button id="mobile-menu-button" class="text-gray-600 focus:outline-none mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Tambahkan di Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-white pb-4 px-4 shadow-lg">
    <a href="{{ route('user.dashboard') }}" class="block py-2 {{ request()->routeIs('dashboard') ? 'text-green-600 font-semibold' : 'text-gray-600' }}">Beranda</a>
    <a href="{{ route('user.paket-konseling') }}" class="block py-2 text-gray-600 hover:text-green-600">Paket Konseling</a>
    <a href="{{ route('user.artikel') }}" class="block py-2 text-gray-600 hover:text-green-600">Artikel</a>
    <a href="{{ route('user.counselors.index') }}" class="block py-2 text-gray-600 hover:text-green-600">Konselor</a>
    <a href="{{ route('user.about') }}" class="block py-2 text-gray-600 hover:text-green-600">Tentang Kami</a>
    <a href="{{ route('user.jadwal-konseling') }}" class="block py-2 text-gray-600 hover:text-green-600">Jadwal Konseling Saya</a>

    <!-- Profil untuk mobile -->
    <div class="pt-4 border-t border-gray-200 mt-4">
      <div class="flex items-center px-4 py-2">
        <img class="w-10 h-10 rounded-full border-2 border-green-500 mr-3" src="{{ Auth::user()->profile_photo_url ?? 'https://via.placeholder.com/40/cccccc/ffffff?text=User' }}" alt="{{ Auth::user()->name }}" />
        <div>
          <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
          <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
        </div>
      </div>
      <a href="{{ route('user.profile.edit') }}" class="block px-4 py-3 text-gray-600 hover:text-green-600 hover:bg-gray-50">
          Edit Profile
      </a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="block w-full text-left px-4 py-3 text-gray-600 hover:text-green-600 hover:bg-gray-50">Logout</button>
      </form>
    </div>
  </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Toggle Mobile Menu
  const mobileMenuButton = document.getElementById('mobile-menu-button');
  const mobileMenu = document.getElementById('mobile-menu');
  
  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', function(e) {
      e.stopPropagation(); // cegah bubbling
      mobileMenu.classList.toggle('hidden');
    });

    // Klik di luar menu
    document.addEventListener('click', function(e) {
      if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
        mobileMenu.classList.add('hidden');
      }
    });
  }

  // Toggle User Dropdown
  const userMenuButton = document.getElementById('user-menu-button');
  const userDropdown = document.getElementById('user-dropdown');

  if (userMenuButton && userDropdown) {
    userMenuButton.addEventListener('click', function(e) {
      e.stopPropagation(); // cegah bubbling
      userDropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', function(e) {
      if (!userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
        userDropdown.classList.add('hidden');
      }
    });
  }
});
</script>
