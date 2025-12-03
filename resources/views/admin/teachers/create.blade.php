<x-admin-layout title="Tambah Guru">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Tambah Guru Baru</h1>

        <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Guru *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input @error('name') border-red-500 @enderror" placeholder="Masukkan nama lengkap">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input @error('email') border-red-500 @enderror" placeholder="Masukkan email">
                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran *</label>
                <input type="text" name="subject" value="{{ old('subject') }}" class="input @error('subject') border-red-500 @enderror" placeholder="Masukkan mata pelajaran">
                @error('subject')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Guru</label>
                <input type="file" name="photo" class="input @error('photo') border-red-500 @enderror" accept="image/jpg,image/jpeg,image/png">
                <p class="text-gray-500 text-sm mt-1">Format: JPG, JPEG, PNG (Maks. 2MB)</p>
                @error('photo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-primary">Simpan Guru</button>
                <a href="{{ route('admin.teachers.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
