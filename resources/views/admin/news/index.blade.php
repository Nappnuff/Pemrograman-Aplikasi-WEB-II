<x-admin-layout title="Daftar Berita">
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold text-white">Daftar Berita</h2>
        <a href="{{ route('admin.news.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
            Tambah Berita
        </a>
    </div>

    @if(session('success'))
    <div class="p-3 mb-3 bg-green-600 text-white rounded">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-lg p-4">
        <table class="w-full text-left text-white">
            <thead>
                <tr class="border-b border-slate-700">
                    <th class="p-3">#</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($news as $item)
                <tr class="border-b border-slate-700">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $item->title }}</td>
                    <td class="p-3">{{ $item->created_at->format('d M Y') }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.news.edit', $item->id) }}" class="px-3 py-1 bg-yellow-500 text-black rounded">
                            Edit
                        </a>

                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($news->count() == 0)
                <tr>
                    <td colspan="4" class="p-3 text-center text-gray-400">
                        Tidak ada data berita.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($news->hasPages())
        <div class="mt-4">
            {{ $news->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
