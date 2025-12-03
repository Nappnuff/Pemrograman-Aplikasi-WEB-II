<x-admin-layout title="Edit Mapel">
    <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kode Mapel</label>
            <input type="text" name="code" class="form-control" value="{{ $mapel->code }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Mapel</label>
            <input type="text" name="name" class="form-control" value="{{ $mapel->name }}" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <input type="number" name="grade_level" class="form-control" value="{{ $mapel->grade_level }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $mapel->description }}</textarea>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</x-admin-layout>
