<x-admin-layout title="Edit Agenda">

    <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $agenda->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4">{{ $agenda->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Acara</label>
            <input type="date" name="event_date" class="form-control" value="{{ $agenda->event_date->format('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Baru (opsional)</label>
            <input type="file" name="photos[]" class="form-control" multiple>
        </div>

        <div class="mb-3">
            <label class="form-label">Sudah Ada Foto</label> <br>
            @if($agenda->photos)
            @foreach ($agenda->photos as $photo)
            <img src="{{ asset('storage/' . $photo) }}" width="100" class="me-2 mb-2">
            @endforeach
            @else
            <p>Tidak ada foto</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Publik?</label>
            <select name="is_public" class="form-control">
                <option value="1" @if($agenda->is_public) selected @endif>Ya (Publik)</option>
                <option value="0" @if(!$agenda->is_public) selected @endif>Tidak (Private)</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</x-admin-layout>
