<x-admin-layout title="Edit Dokumen">

    <form action="{{ route('admin.dokumen.update', $dokumen->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Dokumen</label>
            <input type="text" name="name" class="form-control" value="{{ $dokumen->name }}" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="description" class="form-control" value="{{ $dokumen->description }}">
        </div>

        <div class="mb-3">
            <label>Wajib?</label>
            <select name="is_required" class="form-control">
                <option value="1" {{ $dokumen->is_required ? 'selected' : '' }}>Wajib</option>
                <option value="0" {{ !$dokumen->is_required ? 'selected' : '' }}>Opsional</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.dokumen.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</x-admin-layout>
