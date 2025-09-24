<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Platform Konseling</title>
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
        .photo-upload {
            border: 2px dashed #cbd5e0;
            transition: all 0.3s ease;
        }
        .photo-upload:hover {
            border-color: #06d6a0;
            background-color: #f0fdf4;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full flex flex-col md:flex-row rounded-2xl overflow-hidden shadow-xl bg-white">
        <!-- Illustration Section -->
        <div class="w-full md:w-1/2 bg-gradient-to-br from-cyan-100 to-emerald-100 p-8 flex flex-col items-center justify-center">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold mb-2 brand-gradient">Platform Konseling</h1>
                <p class="text-gray-600">Mulai perjalanan konselingmu bersama kami</p>
            </div>
            <img src="https://illustrations.popsy.co/amber/woman-meditating.svg" 
                 alt="Register Illustration" 
                 class="w-full max-w-md">
            <div class="mt-8 text-center">
                <p class="text-gray-600">Sudah punya akun?</p>
                <a href="{{ route('login') }}" 
                   class="text-emerald-600 font-semibold hover:text-emerald-800 transition">
                    Masuk sekarang
                </a>
            </div>
        </div>

        <!-- Register Form Section -->
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Buat akun baru</h2>
            <p class="text-gray-600 mb-8">Isi data berikut untuk mendaftar</p>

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

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="space-y-5">
                    <!-- Photo Upload -->
                    <div class="photo-upload rounded-lg p-4 text-center cursor-pointer">
                        <div class="mx-auto w-24 h-24 rounded-full bg-gray-200 mb-3 overflow-hidden flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Upload foto profil</p>
                        <p class="text-xs text-gray-500 mt-1">Format JPG/PNG (maks. 2MB)</p>
                        <input type="file" id="photo" name="photo_path" accept="image/*" class="hidden">
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="Nama kamu"
                               required>
                    </div>

                    <!-- Email -->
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

                    <!-- phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">phone number</label>
                        <input type="phone" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="0987654321"
                               required>
                    </div>

                    <!-- Age -->
                    <div>
                        <label for="usia" class="block text-sm font-medium text-gray-700 mb-1">Usia</label>
                        <input type="number" 
                               id="usia" 
                               name="usia" 
                               value="{{ old('usia') }}"
                               min="9"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="Masukkan usia kamu"
                               required>
                        <p class="text-xs text-gray-500 mt-1">Minimal usia 9 tahun</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" 
                               id="password" 
                               name="password"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="••••••••"
                               required>
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                               placeholder="••••••••"
                               required>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input type="checkbox" 
                                   id="terms" 
                                   name="terms"
                                   class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded"
                                   required>
                        </div>
                        <label for="terms" class="ml-2 block text-sm text-gray-700">
                            Saya menyetujui
                            <a href="#" class="text-emerald-600 hover:text-emerald-800">Syarat & Ketentuan</a>
                            dan
                            <a href="#" class="text-emerald-600 hover:text-emerald-800">Kebijakan Privasi</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full btn-primary text-white py-3 px-4 rounded-lg font-semibold shadow-md">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Photo upload preview
        const photoUpload = document.querySelector(".photo-upload");
        const photoInput = document.getElementById("photo");
        const photoPreview = document.querySelector(".photo-upload div");

        photoUpload.addEventListener("click", () => photoInput.click());

        photoInput.addEventListener("change", (e) => {
            const file = e.target.files[0];

            // Reset preview kalau tidak valid
            photoPreview.innerHTML = '';

            if (file) {
                if (!file.type.startsWith('image/')) {
                    alert('Hanya file gambar yang diperbolehkan');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (event) => {
                    photoPreview.innerHTML = `
                        <img src="${event.target.result}" 
                            class="w-full h-full object-cover rounded-full">
                    `;
                };
                reader.readAsDataURL(file);
            }
        });


        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const usia = parseInt(document.getElementById('usia').value);
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok.');
                return;
            }
            
            if (usia < 9) {
                e.preventDefault();
                alert('Usia minimal adalah 9 tahun.');
                return;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password harus minimal 8 karakter.');
                return;
            }

            if (!document.getElementById('terms').checked) {
                e.preventDefault();
                alert('Anda harus menyetujui Syarat & Ketentuan.');
                return;
            }
        });
    </script>
</body>
</html>