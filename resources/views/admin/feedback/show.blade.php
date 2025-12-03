@extends('layouts.admin')

@section('title', 'Detail Feedback')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Feedback</h1>
        <a href="{{ route('admin.feedback.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Feedback</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><strong>Nama:</strong></label>
                        <p class="form-control-plaintext">{{ $feedback->name ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><strong>Email:</strong></label>
                        <p class="form-control-plaintext">{{ $feedback->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label><strong>Pesan:</strong></label>
                <div class="border p-3 bg-light rounded">
                    {!! nl2br(e($feedback->message)) !!}
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><strong>Status:</strong></label>
                        <p>
                            @if($feedback->is_read)
                            <span class="badge badge-success">Sudah Dibaca</span>
                            @else
                            <span class="badge badge-warning">Belum Dibaca</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><strong>Tanggal Dibuat:</strong></label>
                        <p class="form-control-plaintext">{{ $feedback->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.feedback.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <div>
                    @if($feedback->is_read)
                    <form action="{{ route('admin.feedback.markAsUnread', $feedback->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-envelope"></i> Tandai Belum Dibaca
                        </button>
                    </form>
                    @else
                    <form action="{{ route('admin.feedback.markAsRead', $feedback->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-envelope-open"></i> Tandai Sudah Dibaca
                        </button>
                    </form>
                    @endif

                    <a href="{{ route('admin.feedback.edit', $feedback->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
