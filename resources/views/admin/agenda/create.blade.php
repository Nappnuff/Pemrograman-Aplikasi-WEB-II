<x-admin-layout title="Tambah Agenda">

    <form action="{{ route('admin.agenda.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Acara</label>
            <input type="date" name="event_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto (boleh lebih dari 1)</label>
            <input type="file" name="photos[]" class="form-control" multiple>
        </div>

        <div class="mb-3">
            <label class="form-label">Publik?</label>
            <select name="is_public" class="form-control">
                <option value="1">Ya (Publik)</option>
                <option value="0">Tidak (Private)</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</x-admin-layout>
