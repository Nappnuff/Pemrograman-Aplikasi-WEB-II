@extends('layouts.home')

@section('title', $agenda->title ?? 'Agenda')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <!-- Back Button -->
    <a href="{{ route('agenda.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6">
        <i class="fas fa-chevron-left mr-2"></i>Kembali ke Agenda
    </a>

    <!-- Content Card -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
            <h1 class="text-4xl font-bold mb-3">{{ $agenda->title }}</h1>
            <div class="flex items-center space-x-4 text-sm opacity-90">
                <div><i class="fas fa-calendar mr-2"></i>{{ optional($agenda->event_date)->format('l, d F Y') ?? 'TBD' }}</div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8">
            <div class="prose prose-lg max-w-none">
                {!! $agenda->description !!}
            </div>

            <!-- Photos Gallery -->
            @if(!empty($agenda->photos))
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-blue-600 mb-6">Dokumentasi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($agenda->photos as $p)
                    <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition">
                        <img src="{{ asset('storage/'.$p) }}" alt="" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition"></div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 border-t border-blue-200 p-8">
            <p class="text-sm text-gray-600">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Untuk informasi lebih lanjut tentang kegiatan ini, silahkan hubungi sekolah kami.
            </p>
        </div>
    </div>

    <!-- Related Agenda -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-blue-600 mb-6">Agenda Lainnya</h2>
        <div class="grid md:grid-cols-2 gap-6">
            @php
                $related = \App\Models\Agenda::where('is_public', true)
                    ->where('id', '!=', $agenda->id)
                    ->latest()
                    ->take(2)
                    ->get();
            @endphp

            @foreach($related as $rel)
            <a href="{{ route('agenda.show', $rel) }}" class="bg-white p-5 rounded-lg shadow hover:shadow-lg transition border-l-4 border-red-600">
                <h3 class="font-semibold text-blue-700 mb-2">{{ $rel->title }}</h3>
                <p class="text-sm text-gray-600 mb-3">{{ Str::limit(strip_tags($rel->description), 80) }}</p>
                <div class="text-sm text-red-600 font-semibold">
                    <i class="fas fa-calendar mr-1"></i>{{ optional($rel->event_date)->format('d M Y') ?? 'TBD' }}
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
