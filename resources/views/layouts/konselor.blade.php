<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konselor Dashboard - Platform Konseling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#1E40AF',
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Kiri: Logo dan Label -->
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="md:hidden mr-2 text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h1 class="text-xl font-bold text-gray-800">Platform Konseling</h1>
                    <span class="ml-4 px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full hidden md:inline">Konselor</span>
                </div>

                <!-- Kanan: Notifikasi, Nama, Dropdown -->
                <div class="flex items-center space-x-4">
                    <!-- Notifikasi -->
                    <div class="relative">
                        <button id="notification-btn" class="text-gray-600 hover:text-gray-900">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </button>
                    </div>

                    <!-- Nama -->
                    <span class="text-gray-700">{{ auth()->user()->name }}</span>

                    <!-- Avatar + Dropdown -->
                    <div class="relative">
                        <button id="user-menu-btn" class="flex items-center space-x-1">
                            @if (auth()->user()->photo_path)
                                <img src="{{ auth()->user()->photo_url }}" class="w-8 h-8 rounded-full border border-green-400" />
                            @else
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </button>

                        <div id="user-menu"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100">
                            <a href="{{ route('konselor.profile.show') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    <div class="flex">
        <!-- Sidebar Navigation -->
        @include('partials.navbar.konselor-sidebar')

        <!-- Main Content -->
        <main class="flex-1">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle sidebar (mobile)
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');

            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('hidden');
                    sidebar.classList.toggle('block');
                });
            }

            // Toggle user menu dropdown
            const userMenuBtn = document.getElementById('user-menu-btn');
            const userMenu = document.getElementById('user-menu');

            if (userMenuBtn && userMenu) {
                userMenuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    userMenu.classList.toggle('hidden');
                });

                // Close dropdown saat klik di luar
                document.addEventListener('click', function (e) {
                    if (!userMenu.contains(e.target) && !userMenuBtn.contains(e.target)) {
                        userMenu.classList.add('hidden');
                    }
                });
            }

            // Fungsi konfirmasi sesi (Konselor)
            window.confirmSession = function (sessionId) {
                if (confirm('Apakah Anda yakin ingin mengkonfirmasi sesi ini?')) {
                    fetch(`/konselor/sessions/${sessionId}/confirm`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message || 'Gagal mengkonfirmasi sesi.');
                        }
                    });
                }
            }

            // Fungsi membatalkan sesi
            window.cancelSession = function (sessionId) {
                const reason = prompt('Masukkan alasan penolakan:');
                if (reason !== null && reason.trim() !== '') {
                    fetch(`/konselor/sessions/${sessionId}/cancel`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ reason })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message || 'Gagal membatalkan sesi.');
                        }
                    });
                }
            }
        });
    </script>

</body>
</html>