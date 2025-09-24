{{-- @extends('layouts.user')

@section('title', 'Tentang Kami')

@section('content')
<main class="pt-32 pb-20 px-4 md:px-12 bg-white text-gray-800 leading-relaxed">
  <!-- Breadcrumb -->
  <div class="text-sm text-gray-500 mb-4">
    <a href="{{ route('dashboard') }}" class="hover:underline">Home</a> /
    <span class="text-gray-600">Tentang Kami</span>
  </div>

  <!-- Tentang Kami -->
  <section class="mb-12">
    <h1 class="text-3xl font-bold mb-4">Tentang Kami</h1>
    <p class="text-gray-700 text-justify">
      Lorem ipsum dolor sit amet... (isi seperti di HTML tadi)
    </p>
  </section>

  <!-- Visi Misi -->
  <section class="mb-12">
    <h2 class="text-2xl font-bold mb-4">Visi & Misi</h2>
    <p class="text-gray-700 text-justify">
      ...
    </p>
  </section>

  <!-- Fakta Psikologi -->
  <section class="mb-16">
    <h2 class="text-2xl font-bold mb-4">Fakta Psikologi</h2>
    <p class="text-gray-700 text-justify">
      ...
    </p>
  </section>

  <!-- Our Team -->
  <section class="py-16 px-4 md:px-12 bg-white">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Tim Kami</h2>
      <div class="w-24 h-1 bg-green-500 mx-auto mb-12"></div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12">
        <!-- Tim 1 -->
        <div class="team-card ..."> <!-- Copy dari HTML --> </div>
        <!-- Tim 2 -->
        <div class="team-card ..."> <!-- Copy dari HTML --> </div>
        <!-- Tim 3 -->
        <div class="team-card ..."> <!-- Copy dari HTML --> </div>
      </div>

      <div class="mt-16 text-center max-w-3xl mx-auto">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Kenali Tim Profesional Kami</h3>
        <p class="text-gray-600">...</p>
      </div>
    </div>
  </section>
</main>


@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  function toggleMenu() {
    mobileMenu.classList.toggle("hidden");
  }

  mobileMenuButton.addEventListener("click", function (e) {
    e.stopPropagation();
    toggleMenu();
  });

  document.addEventListener("click", function (e) {
    if (!mobileMenu.contains(e.target) && e.target !== mobileMenuButton) {
      mobileMenu.classList.add("hidden");
    }
  });

  mobileMenu.addEventListener("click", function (e) {
    e.stopPropagation();
  });
});
</script>
@endsection --}}


@extends('layouts.user')

@section('title', 'Tentang Kami')

@section('content')
<main class="pt-20 pb-16 px-4 md:px-12 bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl overflow-hidden mb-12">
        <div class="max-w-7xl mx-auto py-16 px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Tentang Kami</h1>
            <p class="text-indigo-100 max-w-3xl mx-auto">
                Menyediakan layanan konseling online dengan tim profesional untuk kesehatan mental yang lebih baik
            </p>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-white transform skew-y-1 origin-bottom"></div>
    </div>

    <!-- Breadcrumb -->
    <nav class="text-sm mb-8 px-4" aria-label="Breadcrumb">
        <ol class="list-none p-0 inline-flex">
            <li class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-800 transition">Home</a>
                <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                    <path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/>
                </svg>
            </li>
            <li class="flex items-center">
                <span class="text-gray-500">Tentang Kami</span>
            </li>
        </ol>
    </nav>

    <!-- Tentang Kami Section -->
    <section class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden mb-12">
        <div class="md:flex">
            <div class="md:w-1/2 bg-gradient-to-br from-indigo-50 to-purple-50 p-8 flex items-center justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/8371/8371454.png" alt="About Us" class="h-64 object-contain">
            </div>
            <div class="md:w-1/2 p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Siapa Kami?</h2>
                <div class="space-y-4 text-gray-600">
                    <p>Kami adalah platform konseling online yang berkomitmen untuk memberikan layanan kesehatan mental yang terjangkau dan profesional.</p>
                    <p>Dengan tim psikolog dan konselor berpengalaman, kami hadir untuk mendampingi Anda melalui berbagai tantangan kehidupan.</p>
                    <p>Sejak berdiri pada tahun 2020, kami telah membantu ribuan klien menemukan solusi dan keseimbangan dalam hidup mereka.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="max-w-4xl mx-auto mb-16">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Visi -->
            <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-indigo-500">
                <div class="flex items-center mb-4">
                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Visi</h3>
                </div>
                <p class="text-gray-600">
                    Menjadi platform konseling online terdepan yang memberikan akses mudah terhadap layanan kesehatan mental berkualitas bagi masyarakat Indonesia.
                </p>
            </div>
            
            <!-- Misi -->
            <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-purple-500">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Misi</h3>
                </div>
                <ul class="space-y-2 text-gray-600 list-disc pl-5">
                    <li>Menyediakan layanan konseling profesional yang terjangkau</li>
                    <li>Meningkatkan kesadaran akan pentingnya kesehatan mental</li>
                    <li>Membangun komunitas yang mendukung pertumbuhan mental</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Fakta Psikologi -->
    <section class="max-w-4xl mx-auto mb-16">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Fakta Psikologi</h2>
            <div class="w-20 h-1 bg-indigo-500 mx-auto"></div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2 p-8">
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-indigo-100 p-2 rounded-full mr-4 mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">1 dari 4 orang</h4>
                                <p class="text-gray-600 text-sm">mengalami masalah kesehatan mental dalam hidupnya</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-indigo-100 p-2 rounded-full mr-4 mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">80% kasus depresi</h4>
                                <p class="text-gray-600 text-sm">dapat ditangani dengan efektif melalui terapi yang tepat</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 bg-gradient-to-br from-indigo-50 to-purple-50 p-8 flex items-center justify-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/8371/8371458.png" alt="Psychology Facts" class="h-48 object-contain">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Tim Kami</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Berkenalan dengan tim profesional yang siap membantu perjalanan kesehatan mental Anda</p>
                <div class="w-20 h-1 bg-indigo-500 mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12">
                <!-- Team Member 1 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="h-48 bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center p-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/4333/4333609.png" alt="Dr. Sarah" class="h-40 object-contain">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Dr. Sarah Wijaya</h3>
                        <p class="text-indigo-600 font-medium mb-3">Psikolog Klinis</p>
                        <p class="text-gray-600 text-sm">Spesialisasi dalam terapi kognitif-perilaku dengan pengalaman 10 tahun.</p>
                        <div class="flex justify-center space-x-3 mt-4">
                            <a href="#" class="text-gray-400 hover:text-indigo-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-indigo-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-indigo-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c5.51 0 10-4.48 10-10S17.51 2 12 2zm6.605 4.61a8.502 8.502 0 011.93 5.314c-.281-.054-3.101-.629-5.943-.271-.065-.141-.12-.293-.184-.445a25.416 25.416 0 00-.564-1.236c3.145-1.28 4.577-3.124 4.761-3.362zM12 3.475c2.17 0 4.154.813 5.662 2.148-.152.216-1.443 1.941-4.48 3.08-1.399-2.57-2.95-4.675-3.189-5A8.687 8.687 0 0112 3.475zm-3.633.803a53.896 53.896 0 013.167 4.935c-3.992 1.063-7.517 1.04-7.896 1.04a8.581 8.581 0 014.729-5.975zM3.453 12.01v-.26c.37.01 4.512.065 8.775-1.215.25.477.477.965.694 1.453-.109.033-.228.065-.336.098-4.404 1.42-6.747 5.303-6.942 5.629a8.522 8.522 0 01-2.19-5.705zM12 20.547a8.482 8.482 0 01-5.239-1.8c.152-.315 1.888-3.656 6.703-5.337.022-.01.033-.01.054-.022a35.318 35.318 0 011.823 6.475 8.4 8.4 0 01-3.341.684zm4.761-1.465c-.086-.52-.542-3.015-1.659-6.084 2.679-.423 5.022.271 5.314.369a8.468 8.468 0 01-3.655 5.715z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="h-48 bg-gradient-to-r from-purple-100 to-indigo-100 flex items-center justify-center p-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/4333/4333607.png" alt="Dr. Adi" class="h-40 object-contain">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Dr. Adi Pratama</h3>
                        <p class="text-purple-600 font-medium mb-3">Konselor Keluarga</p>
                        <p class="text-gray-600 text-sm">Ahli dalam terapi keluarga dan hubungan interpersonal.</p>
                        <div class="flex justify-center space-x-3 mt-4">
                            <!-- Social icons same as above -->
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="h-48 bg-gradient-to-r from-indigo-100 to-blue-100 flex items-center justify-center p-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/4333/4333604.png" alt="Maya" class="h-40 object-contain">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Maya Sari</h3>
                        <p class="text-blue-600 font-medium mb-3">Psikolog Anak & Remaja</p>
                        <p class="text-gray-600 text-sm">Spesialis perkembangan anak dan masalah remaja.</p>
                        <div class="flex justify-center space-x-3 mt-4">
                            <!-- Social icons same as above -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl text-white max-w-7xl mx-auto px-8 mb-16">
        <div class="text-center">
            <h2 class="text-3xl font-bold mb-4">Siap Memulai Perjalanan Kesehatan Mental Anda?</h2>
            <p class="text-indigo-100 mb-8 max-w-2xl mx-auto">
                Tim kami siap membantu Anda menemukan keseimbangan dan kebahagiaan dalam hidup
            </p>
            <a href="{{ route('user.counselors.index') }}" 
               class="inline-block bg-white text-indigo-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold shadow-md transition">
                Temui Konselor Kami
            </a>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");

    function toggleMenu() {
        mobileMenu.classList.toggle("hidden");
    }

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener("click", function (e) {
            e.stopPropagation();
            toggleMenu();
        });

        document.addEventListener("click", function (e) {
            if (!mobileMenu.contains(e.target) && e.target !== mobileMenuButton) {
                mobileMenu.classList.add("hidden");
            }
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});
</script>
@endpush