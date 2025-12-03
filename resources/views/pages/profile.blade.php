@extends('layouts.home')

@section('title','Profil Sekolah')

@section('content')
<div class="pt-16 md:pt-20 pb-16">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-8 shadow-lg animate-fadeInUp">
            <h1 class="text-4xl font-bold mb-2">Profil SDIT Budi Luhur</h1>
            <p class="text-lg opacity-90">Mengenal lebih jauh tentang sekolah, visi, misi, dan perjalanan kami</p>
        </div>

        <!-- Content -->
        <div class="bg-white p-8 rounded-lg shadow hover-lift">
            @if(!empty($page) && $page->content)
            <div class="prose prose-lg">{!! $page->content !!}</div>
            @else
            <div class="text-gray-600">
                <h2 class="text-2xl font-bold text-blue-600 mb-4 border-b-2 border-red-600 pb-2">Visi Kami</h2>
                <p class="mb-6">Menjadi sekolah dasar islam terpadu yang menghasilkan generasi cerdas, terampil, dan berakhlak mulia.</p>

                <h2 class="text-2xl font-bold text-blue-600 mb-4 border-b-2 border-red-600 pb-2">Misi Kami</h2>
                <ul class="list-disc list-inside space-y-2 mb-6">
                    <li>Menyelenggarakan pendidikan berkualitas dengan standar nasional dan internasional</li>
                    <li>Mengembangkan keterampilan akademik dan non-akademik yang seimbang</li>
                    <li>Membentuk karakter siswa yang bermoral, sopan, dan bertanggung jawab</li>
                    <li>Menciptakan lingkungan belajar yang aman, nyaman, dan inklusif</li>
                    <li>Meningkatkan kompetensi tenaga pendidik melalui program pengembangan berkelanjutan</li>
                </ul>

                <h2 class="text-2xl font-bold text-blue-600 mb-4 border-b-2 border-red-600 pb-2">Nilai-Nilai Kami</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="p-4 bg-blue-50 rounded border-l-4 border-blue-600 hover:shadow-lg transition hover-lift animate-slideInLeft">
                    <h3 class="font-semibold text-blue-700 mb-2">Integritas</h3>
                    <p class="text-sm text-gray-600">Jujur dan terpercaya dalam setiap tindakan</p>
                </div>
                <div class="p-4 bg-red-50 rounded border-l-4 border-red-600 hover:shadow-lg transition hover-lift animate-slideInRight">
                    <h3 class="font-semibold text-red-700 mb-2">Keunggulan</h3>
                    <p class="text-sm text-gray-600">Berusaha mencapai standar tertinggi dalam pendidikan</p>
                </div>
                <div class="p-4 bg-blue-50 rounded border-l-4 border-blue-600 hover:shadow-lg transition hover-lift animate-slideInLeft" style="animation-delay: 100ms;">
                    <h3 class="font-semibold text-blue-700 mb-2">Inovasi</h3>
                    <p class="text-sm text-gray-600">Terus berinovasi dalam metode pembelajaran</p>
                </div>
                <div class="p-4 bg-red-50 rounded border-l-4 border-red-600 hover:shadow-lg transition hover-lift animate-slideInRight" style="animation-delay: 100ms;">
                    <h3 class="font-semibold text-red-700 mb-2">Kepedulian</h3>
                    <p class="text-sm text-gray-600">Peduli terhadap kesejahteraan siswa dan masyarakat</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
</div>
@endsection