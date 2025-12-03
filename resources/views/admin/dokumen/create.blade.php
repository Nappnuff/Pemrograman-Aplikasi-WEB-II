<x-admin-layout title="Tambah Dokumen">

    <form action="{{ route('admin.dokumen.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Dokumen</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="description" class="form-control">
        </div>

        <div class="mb-3">
            <label>Wajib?</label>
            <select name="is_required" class="form-control">
                <option value="1">Wajib</option>
                <option value="0">Opsional</option>
            </select>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.dokumen.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</x-admin-layout>
