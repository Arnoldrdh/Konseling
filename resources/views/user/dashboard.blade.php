@extends('layouts.user')

@section('title', 'Dashboard User')

@section('content')
  
<!-- Header dengan padding top lebih besar untuk mengakomodasi navbar -->
<header class="container mx-auto px-4 pt-32 md:pt-40 pb-16 md:pb-24 flex flex-col md:flex-row items-center justify-between">
  <!-- Bagian kiri: Teks -->
  <div class="md:w-1/2 text-center md:text-left mb-10 md:mb-0">
    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 leading-tight mb-6">
      Apa kabarnya kamu hari ini?
    </h1>
    <p class="text-lg text-gray-600 mb-8">
      Temanmu membantumu memahami apa yang saat ini sedang kamu alami dan
      rasakan. Tanpa memberikan judgement, tanpa menggurui. Rasakan
      pengalaman konseling yang tidak ada duanya!
    </p>
    <a href="{{ route('user.paket-konseling') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out inline-block">
      Daftar Konseling
    </a>
  </div>

  <!-- Bagian kanan: Ilustrasi tunggal -->
  <div class="md:w-1/2 flex justify-center items-center relative">
    <div class="w-80 h-auto relative">
      <img
        src="{{ asset('images/illustration.png') }}"
        alt="Ilustrasi Konseling"
        class="rounded-lg shadow-xl object-cover w-full h-full"
        onerror="this.onerror=null;this.src='https://via.placeholder.com/300x360/FFC1D1/DC143C?text=Illustration'"
      />
      <!-- Bubble dekoratif -->
      <div class="absolute -bottom-8 -left-8 w-20 h-20 bg-purple-200 opacity-50 rounded-full mix-blend-multiply filter blur-xl"></div>
      <div class="absolute top-8 -right-8 w-16 h-16 bg-pink-200 opacity-50 rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
  </div>
</header>

<!-- Section 1: Apa Itu Temanmu? -->
<section class="max-w-7xl mx-auto mt-16 px-6 md:px-12 flex flex-col md:flex-row items-center gap-12">
  <div class="relative w-full md:w-1/2 rounded-xl overflow-hidden shadow-lg">
    <img
      src="{{ asset('images/about-temanmu.png') }}"
      alt="Tiga orang muda menggunakan laptop bersama"
      class="object-cover w-full h-full"
      onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400'"
    />
    <!-- Play button overlay -->
    <div class="absolute inset-0 flex justify-center items-center bg-black bg-opacity-30 cursor-pointer" aria-label="Play Video: Apa Itu Temanmu?">
      <svg class="w-16 h-16 text-white opacity-90" fill="currentColor" viewBox="0 0 24 24">
        <path d="M8 5v14l11-7z" />
      </svg>
    </div>
  </div>
  <div class="w-full md:w-1/2 space-y-4">
    <h1 class="text-3xl font-extrabold leading-tight">Apa Itu Temanmu?</h1>
    <p class="text-lg leading-relaxed">
      TemanAnmu adalah platform konseling online yang menyediakan layanan kesehatan mental profesional. 
      Kami menghubungkan Anda dengan konselor berpengalaman untuk membantu mengatasi berbagai masalah 
      psikologis dengan pendekatan yang personal dan empatik.
    </p>
  </div>
</section>

<hr class="my-12 border-t border-gray-300" />

<!-- Section 2: Mau Pilih Konselor Sendiri? -->
<section class="max-w-7xl mx-auto px-6 md:px-12 text-center mb-16">
  <h2 class="text-4xl font-extrabold mb-6">Mau pilih konselor sendiri?</h2>
  <p class="mb-12 max-w-3xl mx-auto text-lg">
    Inilah daftar konselor yang bisa kamu pilih berdasarkan referensi dan
    preferensimu sendiri. Kalau kamu bingung, kamu bisa konsultasi dengan
    admin mau pilih konselor yang mana.
  </p>
  {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
    @foreach($konselors as $konselor)
    <article class="bg-gray-50 p-6 rounded-xl flex gap-6 items-center shadow-md">
      <img
        src="{{ $konselor->photo_url ?? asset('images/default-profile.png') }}"
        alt="{{ $konselor->name }}"
        class="w-24 h-24 rounded-full object-cover flex-shrink-0"
        onerror="this.onerror=null;this.src='https://via.placeholder.com/100'"
      />
      <div class="text-left">
        <h3 class="text-xl font-bold">Konselor {{ $konselor->name }}</h3>
        <p>{{ $konselor->expertise }}</p>
      </div>
    </article>
    @endforeach
  </div> --}}
  <a href="{{ route('user.counselors.index') }}" class="mt-12 bg-green-600 text-white font-bold text-xl py-3 px-10 rounded-xl hover:bg-green-700 transition duration-300 inline-block">
    Lihat Lainnya
  </a>
</section>

<hr class="my-12 border-t border-gray-300" />

<!-- Section 3: Quotes Psikologi Slider -->
<section class="max-w-5xl mx-auto px-6 md:px-12 mb-20">
  <h2 class="text-center text-3xl md:text-4xl font-bold text-gray-800 mb-12">
    <span class="bg-gradient-to-r from-green-500 to-blue-600 bg-clip-text text-transparent">
      "Quotes Psikologi Inspiratif"
    </span>
  </h2>

  <div class="relative overflow-hidden rounded-2xl shadow-2xl">
    <div id="slider" class="flex transition-transform duration-700 ease-[cubic-bezier(0.33,1,0.68,1)]" style="width: 400%">
      <!-- Slide 1 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-10 h-[32rem] flex flex-col items-center justify-center text-center space-y-6">
          <div class="text-5xl md:text-6xl font-serif italic text-blue-500">"</div>
          <p class="text-2xl md:text-3xl font-medium text-gray-800 leading-relaxed max-w-2xl">
            Kesehatan mental adalah perjalanan panjang<br />
            <span class="font-bold text-blue-600">bukan destinasi akhir</span>
          </p>
          <div class="w-24 h-1 bg-blue-400 rounded-full"></div>
          <p class="text-lg text-blue-500">- Psikolog Humanis</p>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-gradient-to-br from-green-50 to-green-100 p-10 h-[32rem] flex flex-col items-center justify-center text-center space-y-6">
          <div class="text-5xl md:text-6xl font-serif italic text-green-500">"</div>
          <p class="text-2xl md:text-3xl font-medium text-gray-800 leading-relaxed max-w-2xl">
            Setiap pikiran yang kamu lawan<br />
            <span class="font-bold text-green-600">justru semakin mengikatmu</span>
          </p>
          <div class="w-24 h-1 bg-green-400 rounded-full"></div>
          <p class="text-lg text-green-500">- Terapis Kognitif</p>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-gradient-to-br from-yellow-50 to-amber-100 p-10 h-[32rem] flex flex-col items-center justify-center text-center space-y-6">
          <div class="text-5xl md:text-6xl font-serif italic text-amber-500">"</div>
          <p class="text-2xl md:text-3xl font-medium text-gray-800 leading-relaxed max-w-2xl">
            Masalah adalah batu loncatan<br />
            <span class="font-bold text-amber-600">menuju versi terbaik dirimu</span>
          </p>
          <div class="w-24 h-1 bg-amber-400 rounded-full"></div>
          <p class="text-lg text-amber-500">- Konselor Growth</p>
        </div>
      </div>

      <!-- Slide 4 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-gradient-to-br from-purple-50 to-violet-100 p-10 h-[32rem] flex flex-col items-center justify-center text-center space-y-6">
          <div class="text-5xl md:text-6xl font-serif italic text-violet-500">"</div>
          <p class="text-2xl md:text-3xl font-medium text-gray-800 leading-relaxed max-w-2xl">
            Meminta bantuan adalah tanda<br />
            <span class="font-bold text-violet-600">kekuatan, bukan kelemahan</span>
          </p>
          <div class="w-24 h-1 bg-violet-400 rounded-full"></div>
          <p class="text-lg text-violet-500">- Psikolog Klinis</p>
        </div>
      </div>
    </div>

    <!-- Navigation Arrows -->
    <button id="prevBtn" aria-label="Previous slide" class="absolute left-6 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full p-3 shadow-xl transition-all duration-300 hover:scale-110">
      <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
    <button id="nextBtn" aria-label="Next slide" class="absolute right-6 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full p-3 shadow-xl transition-all duration-300 hover:scale-110">
      <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
    </button>
  </div>

  <!-- Slider Indicators -->
  <div class="flex justify-center space-x-3 mt-8">
    <button aria-label="Slide 1" class="w-4 h-4 rounded-full bg-blue-500/80 hover:bg-blue-600 transition slider-dot" data-slide="0"></button>
    <button aria-label="Slide 2" class="w-4 h-4 rounded-full bg-green-500/80 hover:bg-green-600 transition slider-dot" data-slide="1"></button>
    <button aria-label="Slide 3" class="w-4 h-4 rounded-full bg-amber-500/80 hover:bg-amber-600 transition slider-dot" data-slide="2"></button>
    <button aria-label="Slide 4" class="w-4 h-4 rounded-full bg-violet-500/80 hover:bg-violet-600 transition slider-dot" data-slide="3"></button>
  </div>
</section>

<hr class="my-12 border-t border-yellow-400" />

<!-- Section 4: Testimoni Pengguna -->
<section class="bg-yellow-400 py-16 px-6 md:px-12">
  <div class="max-w-7xl mx-auto text-center">
    <h2 class="text-4xl font-extrabold mb-6 text-white">Testimoni Pengguna</h2>
    <p class="mb-12 text-lg max-w-4xl mx-auto text-yellow-100">
      Untuk menjaga asas kerahasiaan klien, kami tidak mencantumkan nama
      sebenarnya dan hanya menyampaikan isi testimoni jujur dari klien
      setelah mengalami proses konseling.
    </p>
    {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      @foreach($testimonials as $testimonial)
      <article class="bg-white p-8 rounded-xl shadow-md text-left">
        <h3 class="text-3xl font-extrabold mb-4">{{ $testimonial->title }}</h3>
        <p class="text-gray-600 leading-relaxed">{{ $testimonial->content }}</p>
        <p class="mt-6 font-bold text-lg">{{ $testimonial->session_info }}</p>
      </article>
      @endforeach
    </div> --}}
  </div>
</section>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Slider Logic
  const slider = document.getElementById('slider');
  const slides = slider ? slider.children.length : 0;
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const dots = document.querySelectorAll('.slider-dot');
  let currentIndex = 0;
  let autoSlideInterval;

  if (slider) {
    // Initialize slider position
    updateSlider(currentIndex);
    startAutoSlide();

    // Navigation arrows
    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        stopAutoSlide();
        updateSlider(currentIndex - 1);
        startAutoSlide();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        stopAutoSlide();
        updateSlider(currentIndex + 1);
        startAutoSlide();
      });
    }

    // Dot indicators
    if (dots) {
      dots.forEach((dot) => {
        dot.addEventListener('click', () => {
          stopAutoSlide();
          updateSlider(parseInt(dot.dataset.slide));
          startAutoSlide();
        });
      });
    }
  }

  function updateSlider(index) {
    if (index < 0) index = slides - 1;
    if (index >= slides) index = 0;
    currentIndex = index;

    slider.style.transform = `translateX(-${index * 100}%)`;

    // Update dot indicators
    if (dots) {
      dots.forEach((dot, i) => {
        if (i === index) {
          dot.classList.remove('bg-gray-300');
          dot.classList.add('bg-opacity-80');
        } else {
          dot.classList.add('bg-gray-300');
          dot.classList.remove('bg-opacity-80');
        }
      });
    }
  }

  function startAutoSlide() {
    stopAutoSlide(); // Clear existing interval
    autoSlideInterval = setInterval(() => {
      updateSlider(currentIndex + 1);
    }, 5000); // Change slide every 5 seconds
  }

  function stopAutoSlide() {
    clearInterval(autoSlideInterval);
  }

  // Pause auto-slide when hovering over slider
  if (slider) {
    slider.parentElement.addEventListener('mouseenter', stopAutoSlide);
    slider.parentElement.addEventListener('mouseleave', startAutoSlide);
  }
});
</script>
@endsection
