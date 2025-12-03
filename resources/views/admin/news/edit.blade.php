<x-admin-layout title="Edit Berita">
    <h2 class="text-xl font-bold text-white mb-4">Edit Berita</h2>

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="bg-slate-800 border border-slate-700 p-6 rounded-lg text-white">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="block mb-1">Judul Berita</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" class="w-full p-2 rounded bg-slate-700 text-white" required>
            @error('title')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="block mb-1">Isi Berita</label>
            <textarea name="content" rows="6" class="w-full p-2 rounded bg-slate-700 text-white" required>{{ old('content', $news->content) }}</textarea>
            @error('content')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="block mb-1">Gambar (opsional)</label>

            @if($news->thumbnail)
            <p class="mb-2">Gambar Saat Ini:</p>
            <img src="{{ asset('storage/' . $news->thumbnail) }}" class="w-40 mb-3 rounded">
            @endif

            <input type="file" name="image" class="w-full p-2 rounded bg-slate-700 text-white">
            @error('image')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 rounded text-black">
            Update
        </button>

        <a href="{{ route('admin.news.index') }}" class="px-3 py-2 bg-gray-600 hover:bg-gray-700 rounded ml-2">
            Kembali
        </a>
    </form>
</x-admin-layout>
