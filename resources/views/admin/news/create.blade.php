<x-admin-layout title="Tambah Berita">
    <h2 class="text-xl font-bold text-white mb-4">Tambah Berita</h2>

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="bg-slate-800 border border-slate-700 p-6 rounded-lg text-white">
        @csrf

        <div class="mb-3">
            <label class="block mb-1">Judul Berita</label>
            <input type="text" name="title" class="w-full p-2 rounded bg-slate-700 text-white" required value="{{ old('title') }}">
            @error('title')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="block mb-1">Isi Berita</label>
            <textarea name="content" rows="6" class="w-full p-2 rounded bg-slate-700 text-white" required>{{ old('content') }}</textarea>
            @error('content')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="block mb-1">Gambar (opsional)</label>
            <input type="file" name="image" class="w-full p-2 rounded bg-slate-700 text-white">
            @error('image')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded">
            Simpan
        </button>

        <a href="{{ route('admin.news.index') }}" class="px-3 py-2 bg-gray-600 hover:bg-gray-700 rounded ml-2">
            Kembali
        </a>
    </form>
</x-admin-layout>
