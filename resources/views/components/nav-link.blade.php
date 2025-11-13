@props(['active' => false, 'icon' => null])

<a {{ $attributes }} 
class="flex items-center gap-3 {{ $active ? 'text-white bg-slate-900' : 'text-gray-300 hover:bg-slate-700 hover:text-white' }}  rounded p-2  transition-colors duration-200" aria-current="{{ $active ? 'page' : false }}">
         {{-- Slot ikon --}}
        @isset($icon)
            <span class="w-5 h-5">
                {{ $icon }}
            </span>
        @endisset
            {{-- Slot teks --}}
        <span>{{ $slot }}</span>
    </a>