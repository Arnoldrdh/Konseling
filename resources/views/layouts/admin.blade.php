<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg min-h-screen px-6 py-8 fixed">
        <h1 class="text-2xl font-bold text-primary mb-8">Admin Panel</h1>
        <nav class="space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="block text-gray-700 hover:text-primary font-medium">
                🏠 Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" class="block text-gray-700 hover:text-primary font-medium">
                👤 Kelola Users
            </a>
            <a href="{{ route('admin.konselors.index') }}" class="block text-gray-700 hover:text-primary font-medium">
                🧑‍⚕️ Kelola Konselor
            </a>
            <a href="{{ route('admin.konselor-requests') }}" class="block text-gray-700 hover:text-primary font-medium">
                📅 Konselor Request
            </a>
            <a href="{{ route('admin.sessions.index') }}" class="block text-gray-700 hover:text-primary font-medium">
                📅 Kelola Sesi
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-red-600 hover:text-red-800 font-medium mt-4">
                    🔒 Logout
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1">
        @include('partials.navbar.admin-navbar') {{-- Navbar atas --}}
        
        <main class="px-8 py-6">
            @yield('content')
        </main>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const adminBtn = document.getElementById('admin-menu-btn');
        const adminMenu = document.getElementById('admin-menu');

        if (adminBtn && adminMenu) {
            adminBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                adminMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function (e) {
                if (!adminMenu.contains(e.target) && !adminBtn.contains(e.target)) {
                    adminMenu.classList.add('hidden');
                }
            });
        }
    });
    </script>

</body>
</html>
