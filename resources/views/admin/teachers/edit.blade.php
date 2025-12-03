<x-admin-layout title="Edit Guru">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Edit Data Guru</h1>

        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Guru *</label>
                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="input @error('name') border-red-500 @enderror">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="input @error('email') border-red-500 @enderror">
                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran *</label>
                <input type="text" name="subject" value="{{ old('subject', $teacher->subject) }}" class="input @error('subject') border-red-500 @enderror">
                @error('subject')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Guru Saat Ini</label>
                @if($teacher->photo)
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-20 h-20 object-cover rounded-lg border">
                    <span class="text-sm text-gray-600">Foto saat ini</span>
                </div>
                @else
                <p class="text-gray-500 text-sm">Tidak ada foto</p>
                @endif

                <label class="block text-sm font-medium text-gray-700 mb-2 mt-4">Ubah Foto</label>
                <input type="file" name="photo" class="input @error('photo') border-red-500 @enderror" accept="image/jpg,image/jpeg,image/png">
                <p class="text-gray-500 text-sm mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                @error('photo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-primary">Update Data Guru</button>
                <a href="{{ route('admin.teachers.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
