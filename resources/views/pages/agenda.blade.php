@extends('layouts.home')

@section('title','Agenda Sekolah')

@section('content')
<div class="pt-16 md:pt-20 pb-16">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-8 shadow-lg animate-fadeInUp">
            <h1 class="text-4xl font-bold mb-2">Agenda Sekolah</h1>
            <p class="text-lg opacity-90">Rangkaian kegiatan dan acara SDIT Budi Luhur</p>
        </div>

        @if(empty($agendas) || $agendas->isEmpty())
            <div class="bg-white p-8 rounded-lg shadow text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">Belum ada agenda untuk saat ini.</p>
            </div>
        @else
            <div class="space-y-4">
            @foreach($agendas as $i => $agenda)
                <article class="bg-white p-6 rounded-lg shadow border-l-4 border-red-600 hover:shadow-lg transition hover-lift animate-slideInRight" style="animation-delay: {{ $i * 100 }}ms;">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="font-bold text-xl text-blue-700 flex-1">{{ $agenda->title }}</h3>
                        <div class="text-sm font-semibold text-red-600 flex-shrink-0 ml-4">
                            <i class="fas fa-calendar mr-1"></i>{{ optional($agenda->event_date)->format('d M Y') ?? 'TBD' }}
                        </div>
                    </div>

                    <p class="text-gray-600 mb-4">{!! \Illuminate\Support\Str::limit(strip_tags($agenda->description), 300) !!}</p>

                    @if(!empty($agenda->photos))
                    <div class="mt-4 flex gap-3 flex-wrap">
                        @foreach($agenda->photos as $p)
                        <img src="{{ asset('storage/'.$p) }}" alt="" class="h-24 w-24 object-cover rounded hover:shadow-lg transition cursor-pointer" onclick="this.classList.toggle('ring-2')">
                        @endforeach
                    </div>
                    @endif
                </article>
            @endforeach
            </div>

        @if(method_exists($agendas, 'links'))
        <div class="mt-8">
            {{ $agendas->links() }}
        </div>
        @endif
    @endif
    </div>
</div>
@endsection
