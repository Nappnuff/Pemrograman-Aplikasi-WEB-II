@extends('layouts.home')

@section('title','Mata Pelajaran')

@section('content')
<div class="pt-16 md:pt-20 pb-16">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-8 shadow-lg animate-fadeInUp">
            <h1 class="text-4xl font-bold mb-2">Mata Pelajaran & Ekstrakurikuler</h1>
            <p class="text-lg opacity-90">Kurikulum lengkap dan berbagai pilihan kegiatan pengembangan minat bakat</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Subjects -->
            <div class="bg-white p-8 rounded-lg shadow-lg hover-lift animate-slideInLeft">
                <h2 class="text-2xl font-bold text-blue-600 mb-6 flex items-center border-b-2 border-red-600 pb-3">
                    <i class="fas fa-book-open text-red-600 mr-3"></i>Mata Pelajaran
                </h2>

                @if($mapels->isEmpty())
                    <p class="text-gray-600">Tidak ada data mata pelajaran saat ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach($mapels as $m)
                        <div class="p-3 bg-blue-50 rounded border-l-4 border-red-600 hover:shadow-md transition hover-lift">
                            <div class="font-semibold text-blue-700">{{ $m->name ?? $m->nama ?? '—' }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-graduation-cap mr-1"></i>Kelas: {{ $m->grade_level ?? '-' }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Activities -->
            <div class="bg-white p-8 rounded-lg shadow-lg hover-lift animate-slideInRight">
                <h2 class="text-2xl font-bold text-blue-600 mb-6 flex items-center border-b-2 border-red-600 pb-3">
                    <i class="fas fa-star text-red-600 mr-3"></i>Ekstrakurikuler Unggulan
                </h2>

                <ul class="space-y-4">
                    <li class="flex items-start space-x-3">
                        <div class="bg-red-100 p-2 rounded flex-shrink-0 mt-1">
                            <i class="fas fa-basketball text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Olahraga</h3>
                            <p class="text-sm text-gray-600">Futsal, Badminton, Voli, Catur, Lari</p>
                        </div>
                    </li>

                <li class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded flex-shrink-0 mt-1">
                        <i class="fas fa-palette text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Seni</h3>
                        <p class="text-sm text-gray-600">Menyanyi, Tari, Lukis, Drama, Musik</p>
                    </div>
                </li>

                <li class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded flex-shrink-0 mt-1">
                        <i class="fas fa-globe text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Bahasa</h3>
                        <p class="text-sm text-gray-600">English Club, Arab Language, Mandarin</p>
                    </div>
                </li>

                <li class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded flex-shrink-0 mt-1">
                        <i class="fas fa-microscope text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Sains & Teknologi</h3>
                        <p class="text-sm text-gray-600">Robotik, Coding, Science Club, Astronomi</p>
                    </div>
                </li>

                <li class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded flex-shrink-0 mt-1">
                        <i class="fas fa-users text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Kepemimpinan & Sosial</h3>
                        <p class="text-sm text-gray-600">Pramuka, PMR, Palang Merah Remaja</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <!-- Info Box -->
    <div class="mt-12 bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg animate-slideInUp">
        <h3 class="font-bold text-blue-700 mb-2">Pendaftaran Ekstrakurikuler</h3>
        <p class="text-gray-700">Setiap siswa dapat mengikuti minimal satu kegiatan ekstrakurikuler sesuai minat dan bakat mereka. Pendaftaran dibuka setiap awal tahun ajaran. Hubungi bagian kesiswaan untuk informasi lebih lanjut.</p>
    </div>
    </div>
</div>
@endsection
