@extends('layouts.home')

@section('title','Home - SDIT Budi Luhur')

@section('content')
<!-- Hero Carousel Section -->
<div class="w-full overflow-hidden rounded-b-3xl shadow-lg mb-12">
    <div id="heroCarousel" class="relative w-full h-96">
        <!-- Slide 1 -->
        <div class="carousel-slide absolute w-full h-full transition-opacity duration-500 opacity-100">
            <img src="{{ asset('images/homefoto.jpeg') }}" alt="Sekolah SDIT Budi Luhur" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <div class="text-center text-white px-6">
                    <h1 class="text-5xl font-bold mb-4 animate-fadeInUp">Selamat Datang di SDIT Budi Luhur</h1>
                    <p class="text-xl opacity-95 mb-8 animate-fadeInUp" style="animation-delay: 200ms;">Sekolah Dasar Islam Terpadu yang berkomitmen membangun karakter, kreativitas, dan prestasi siswa.</p>
                    <a href="{{ route('registration.create') }}" class="inline-block bg-red-600 text-white font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-red-700 transition hover-lift animate-fadeInUp" style="animation-delay: 400ms;">
                        <i class="fas fa-pen mr-2"></i>Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="carousel-slide absolute w-full h-full transition-opacity duration-500 opacity-0">
            <img src="{{ asset('images/homefoto2.jpeg') }}" alt="Aktivitas Siswa" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <div class="text-center text-white px-6">
                    <h1 class="text-5xl font-bold mb-4 animate-slideInLeft">Program Pembelajaran Berkualitas</h1>
                    <p class="text-xl opacity-95 mb-8 animate-slideInLeft" style="animation-delay: 200ms;">Dengan kurikulum terkini dan metode pembelajaran inovatif yang berpusat pada peserta didik.</p>
                    <a href="{{ route('profile') }}" class="inline-block bg-red-600 text-white font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-red-700 transition hover-lift animate-slideInLeft" style="animation-delay: 400ms;">
                        <i class="fas fa-arrow-right mr-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="carousel-slide absolute w-full h-full transition-opacity duration-500 opacity-0">
            <img src="{{ asset('images/homefoto3.jpeg') }}" alt="Fasilitas Sekolah" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <div class="text-center text-white px-6">
                    <h1 class="text-5xl font-bold mb-4 animate-slideInRight">Fasilitas Modern & Lengkap</h1>
                    <p class="text-xl opacity-95 mb-8 animate-slideInRight" style="animation-delay: 200ms;">Lingkungan belajar yang aman, nyaman, dan dilengkapi teknologi terkini untuk mendukung prestasi siswa.</p>
                    <a href="{{ route('agenda.index') }}" class="inline-block bg-red-600 text-white font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-red-700 transition hover-lift animate-slideInRight" style="animation-delay: 400ms;">
                        <i class="fas fa-calendar mr-2"></i>Lihat Agenda
                    </a>
                </div>
            </div>
        </div>

        <!-- Carousel Controls -->
        <button onclick="prevSlide()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white w-12 h-12 rounded-full flex items-center justify-center transition z-10">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button onclick="nextSlide()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white w-12 h-12 rounded-full flex items-center justify-center transition z-10">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Carousel Indicators -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
            <button onclick="currentSlide(0)" class="carousel-indicator w-3 h-3 rounded-full bg-white/70 hover:bg-white transition"></button>
            <button onclick="currentSlide(1)" class="carousel-indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white transition"></button>
            <button onclick="currentSlide(2)" class="carousel-indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white transition"></button>
        </div>
    </div>
</div>

<script>
    let currentIndex = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.carousel-indicator');
    const totalSlides = slides.length;
    let autoPlayInterval;

    function showSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        slides.forEach((slide, i) => {
            slide.style.opacity = i === currentIndex ? '1' : '0';
            slide.style.zIndex = i === currentIndex ? '10' : '0';
        });
        indicators.forEach((indicator, i) => {
            indicator.style.backgroundColor = i === currentIndex ? 'rgba(255,255,255,1)' : 'rgba(255,255,255,0.5)';
        });
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
        resetAutoPlay();
    }

    function prevSlide() {
        showSlide(currentIndex - 1);
        resetAutoPlay();
    }

    function currentSlide(index) {
        showSlide(index);
        resetAutoPlay();
    }

    function autoPlay() {
        showSlide(currentIndex + 1);
    }

    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        autoPlayInterval = setInterval(autoPlay, 5000);
    }

    // Initialize carousel
    showSlide(0);
    autoPlayInterval = setInterval(autoPlay, 5000);
</script>

<!-- Key Features -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16 max-w-7xl mx-auto px-4">
    <div class="bg-white p-6 rounded-lg shadow text-center border-t-4 border-blue-600 hover:shadow-lg transition hover-lift animate-fadeInUp">
        <i class="fas fa-chalkboard-user text-4xl text-blue-600 mb-3"></i>
        <h3 class="text-xl font-semibold text-blue-600 mb-2">Guru Berpengalaman</h3>
        <p class="text-gray-600">Tenaga pendidik profesional yang berdedikasi untuk membimbing siswa mencapai potensi terbaiknya dengan metode pembelajaran modern.</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow text-center border-t-4 border-red-600 hover:shadow-lg transition hover-lift animate-fadeInUp" style="animation-delay: 100ms;">
        <i class="fas fa-building text-4xl text-red-600 mb-3"></i>
        <h3 class="text-xl font-semibold text-red-600 mb-2">Fasilitas Modern</h3>
        <p class="text-gray-600">Ruang kelas nyaman, laboratorium lengkap, perpustakaan digital, dan lingkungan belajar yang aman serta kondusif.</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow text-center border-t-4 border-blue-600 hover:shadow-lg transition hover-lift animate-fadeInUp" style="animation-delay: 200ms;">
        <i class="fas fa-book-open text-4xl text-blue-600 mb-3"></i>
        <h3 class="text-xl font-semibold text-blue-600 mb-2">Kurikulum Terkini</h3>
        <p class="text-gray-600">Pembelajaran berstandar nasional yang dipadukan dengan pengembangan karakter, akhlak, dan kreativitas.</p>
    </div>
</div>

<div class="bg-blue-50 p-12 rounded-lg shadow-inner mb-16 max-w-7xl mx-auto px-4 border-l-4 border-red-600">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-blue-600 mb-8 animate-fadeInUp">Mengapa Memilih SDIT Budi Luhur?</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="flex items-start space-x-3 animate-slideInLeft">
                <i class="fas fa-check-circle text-red-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                    <h4 class="font-semibold text-gray-800">Pendekatan Pembelajaran Aktif</h4>
                    <p class="text-gray-600 text-sm">Metode interaktif dan menyenangkan yang melibatkan siswa secara aktif</p>
                </div>
            </div>
            <div class="flex items-start space-x-3 animate-slideInRight">
                <i class="fas fa-check-circle text-red-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                    <h4 class="font-semibold text-gray-800">Program Ekstrakurikuler Variatif</h4>
                    <p class="text-gray-600 text-sm">Berbagai pilihan kegiatan untuk mengembangkan minat dan bakat siswa</p>
                </div>
            </div>
            <div class="flex items-start space-x-3 animate-slideInLeft">
                <i class="fas fa-check-circle text-red-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                    <h4 class="font-semibold text-gray-800">Fokus Nilai Karakter</h4>
                    <p class="text-gray-600 text-sm">Pembentukan karakter, akhlak mulia, dan etika sejak dini</p>
                </div>
            </div>
            <div class="flex items-start space-x-3 animate-slideInRight">
                <i class="fas fa-check-circle text-red-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                    <h4 class="font-semibold text-gray-800">Lingkungan Ramah & Inklusif</h4>
                    <p class="text-gray-600 text-sm">Sekolah yang aman, nyaman, dan menghargai keberagaman</p>
                </div>
            </div>
        </div>
    </div>
</div>
@if(!empty($page) && $page->content)
<div class="prose prose-lg max-w-4xl mx-auto mb-20 px-4">
    {!! $page->content !!}
</div>
@endif

<!-- News Section -->
@if(!empty($news) && $news->count())
<section class="mb-16 max-w-7xl mx-auto px-4 border-t-4 border-red-600 pt-8">
    <h2 class="text-3xl font-bold text-blue-600 mb-8 animate-fadeInUp">Berita Terbaru</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($news as $i => $n)
        <article class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition hover-lift animate-scaleIn" style="animation-delay: {{ $i * 100 }}ms;">
            @if($n->image)
            <img src="{{ asset('storage/'.$n->image) }}" alt="{{ $n->title }}" class="w-full h-40 object-cover">
            @else
            <div class="w-full h-40 bg-blue-100 flex items-center justify-center">
                <i class="fas fa-newspaper text-blue-400 text-3xl"></i>
            </div>
            @endif
            <div class="p-4">
                <h3 class="font-semibold text-blue-700 mb-2">{{ $n->title }}</h3>
                <p class="text-sm text-gray-600">{{ Str::limit(strip_tags($n->content), 100) }}</p>
                <a href="#" class="text-red-600 text-sm mt-3 inline-block font-semibold hover:text-red-700">Baca selengkapnya →</a>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endif

<!-- Agenda Section -->
@if(!empty($agendas) && $agendas->count())
<section class="mb-16 max-w-7xl mx-auto px-4 border-l-4 border-red-600 pl-6">
    <h2 class="text-3xl font-bold text-blue-600 mb-8 animate-fadeInUp">Agenda Sekolah</h2>
    <div class="space-y-3">
        @foreach($agendas as $i => $a)
        <div class="bg-white p-5 rounded-lg shadow border-l-4 border-red-600 hover:shadow-lg transition hover-lift animate-slideInRight" style="animation-delay: {{ $i * 100 }}ms;">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="font-semibold text-blue-700">{{ $a->title }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit(strip_tags($a->description), 150) }}</p>
                </div>
                <div class="text-right ml-4 flex-shrink-0">
                    <div class="text-sm text-red-600 font-semibold">
                        <i class="fas fa-calendar mr-1"></i>{{ optional($a->event_date)->format('d M Y') ?? 'TBD' }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6 text-center">
        <a href="{{ route('agenda.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded inline-block font-semibold hover:bg-blue-700 transition hover-lift">Lihat Semua Agenda →</a>
    </div>
</section>
@endif

<!-- Subjects & Activities -->
@if(!empty($mapels) && $mapels->count())
<section class="mb-16 max-w-7xl mx-auto px-4 border-r-4 border-red-600 pr-6">
    <h2 class="text-3xl font-bold text-blue-600 mb-8 animate-fadeInUp">Mata Pelajaran & Ekstrakurikuler</h2>
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition hover-lift animate-slideInLeft">
            <h3 class="font-semibold text-xl text-blue-700 mb-4 flex items-center border-b-2 border-red-600 pb-3">
                <i class="fas fa-book-open text-red-600 mr-2"></i>Mata Pelajaran
            </h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach($mapels as $m)
                <div class="p-3 bg-blue-50 rounded border-l-4 border-red-600 hover:bg-blue-100 transition">
                    <div class="font-medium text-gray-800">{{ $m->name ?? $m->nama ?? '—' }}</div>
                    <div class="text-xs text-gray-500">Kelas: {{ $m->grade_level ?? '-' }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition hover-lift animate-slideInRight">
            <h3 class="font-semibold text-xl text-blue-700 mb-4 flex items-center border-b-2 border-red-600 pb-3">
                <i class="fas fa-star text-red-600 mr-2"></i>Ekstrakurikuler Unggulan
            </h3>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start"><i class="fas fa-trophy text-red-600 mr-2 mt-1 flex-shrink-0"></i>Olahraga (Futsal, Badminton, Voli)</li>
                <li class="flex items-start"><i class="fas fa-trophy text-red-600 mr-2 mt-1 flex-shrink-0"></i>Seni (Menyanyi, Tari, Lukis)</li>
                <li class="flex items-start"><i class="fas fa-trophy text-red-600 mr-2 mt-1 flex-shrink-0"></i>Bahasa (English, Arab)</li>
                <li class="flex items-start"><i class="fas fa-trophy text-red-600 mr-2 mt-1 flex-shrink-0"></i>Sains (Robotik, Coding)</li>
                <li class="flex items-start"><i class="fas fa-trophy text-red-600 mr-2 mt-1 flex-shrink-0"></i>Kepemimpinan (Pramuka, PMR)</li>
            </ul>
        </div>
    </div>
</section>
@endif
@endsection
