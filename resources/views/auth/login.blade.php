<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Platform Konseling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#06d6a0',
                        secondary: '#118ab2',
                        accent: '#ff6b6b',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .brand-gradient {
            background: linear-gradient(90deg, #ff6b6b 0%, #ffd166 25%, #06d6a0 50%, #118ab2 75%, #6a4c93 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .btn-primary {
            background: linear-gradient(90deg, #06d6a0 0%, #118ab2 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(6, 214, 160, 0.4);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full flex flex-col md:flex-row rounded-2xl overflow-hidden shadow-xl bg-white">
        <!-- Illustration Section -->
        <div class="w-full md:w-1/2 bg-gradient-to-br from-cyan-100 to-emerald-100 p-8 flex flex-col items-center justify-center">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold mb-2 brand-gradient">Platform Konseling</h1>
                <p class="text-gray-600">Konseling online yang ramah dan tanpa judgment</p>
            </div>
            <img src="https://illustrations.popsy.co/amber/student-sitting-on-books.svg" 
                 alt="Konseling Illustration" 
                 class="w-full max-w-md">
            <div class="mt-8 text-center">
                <p class="text-gray-600">Belum punya akun?</p>
                <a href="{{ route('register') }}" 
                   class="text-emerald-600 font-semibold hover:text-emerald-800 transition">
                    Daftar sekarang
                </a>
            </div>
        </div>

        <!-- Login Form Section -->
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat datang kembali!</h2>
            <p class="text-gray-600 mb-8">Masuk untuk melanjutkan sesi konselingmu</p>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="email@contoh.com"
                               required>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" 
                               id="password" 
                               name="password"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="••••••••"
                               required>
                        <div class="flex justify-end mt-2">
                            <a href="#" class="text-sm text-emerald-600 hover:text-emerald-800">Lupa password?</a>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="remember" 
                               name="remember"
                               class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                    </div>

                    <button type="submit" class="w-full btn-primary text-white py-3 px-4 rounded-lg font-semibold shadow-md">
                        Masuk
                    </button>

                    <div class="relative mt-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">Atau masuk dengan</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <button type="button" class="flex items-center justify-center py-2 px-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google" class="h-5 w-5 mr-2">
                            <span>Google</span>
                        </button>
                        <button type="button" class="flex items-center justify-center py-2 px-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <img src="https://www.svgrepo.com/show/303500/facebook-3-logo.svg" alt="Facebook" class="h-5 w-5 mr-2">
                            <span>Facebook</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Simple form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('Mohon isi semua field yang diperlukan.');
            }
        });
    </script>
</body>
</html>