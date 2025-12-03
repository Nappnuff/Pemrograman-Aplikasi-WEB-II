@extends('layouts.admin')

@section('title', 'Edit Feedback')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Feedback</h1>
        <a href="{{ route('admin.feedback.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Feedback</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.feedback.update', $feedback->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $feedback->name) }}" placeholder="Masukkan nama" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $feedback->email) }}" placeholder="Masukkan email" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Pesan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" placeholder="Masukkan pesan feedback" required>{{ old('message', $feedback->message) }}</textarea>
                    @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        Minimum 10 karakter
                    </small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="is_read">Status Baca <span class="text-danger">*</span></label>
                            <select class="form-control @error('is_read') is-invalid @enderror" id="is_read" name="is_read" required>
                                <option value="0" {{ old('is_read', $feedback->is_read) == 0 ? 'selected' : '' }}>
                                    Belum Dibaca
                                </option>
                                <option value="1" {{ old('is_read', $feedback->is_read) == 1 ? 'selected' : '' }}>
                                    Sudah Dibaca
                                </option>
                            </select>
                            @error('is_read')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Informasi Tambahan</label>
                            <div class="border p-2 bg-light rounded">
                                <small class="text-muted">
                                    <strong>Dibuat:</strong> {{ $feedback->created_at->format('d/m/Y H:i') }}<br>
                                    <strong>Diupdate:</strong> {{ $feedback->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <a href="{{ route('admin.feedback.show', $feedback->id) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                        <a href="{{ route('admin.feedback.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div>
                        <button type="reset" class="btn btn-outline-secondary mr-2">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui Feedback
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Character counter for message
    document.addEventListener('DOMContentLoaded', function() {
        const messageTextarea = document.getElementById('message');
        const charCount = document.createElement('small');
        charCount.className = 'form-text text-muted float-right';
        charCount.id = 'charCount';

        messageTextarea.parentNode.appendChild(charCount);

        function updateCharCount() {
            const length = messageTextarea.value.length;
            charCount.textContent = `${length} karakter`;

            if (length < 10) {
                charCount.classList.add('text-danger');
                charCount.classList.remove('text-success');
            } else {
                charCount.classList.remove('text-danger');
                charCount.classList.add('text-success');
            }
        }

        messageTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    });

</script>
@endsection
