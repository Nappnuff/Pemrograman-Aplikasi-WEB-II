@extends('layouts.admin')

@section('title', 'Manajemen Feedback')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Feedback</h1>
        <a href="{{ route('admin.feedback.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Feedback
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Feedback</h6>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form action="{{ route('admin.feedback.index') }}" method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama, email, atau pesan..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">Filter</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedbacks as $feedback)
                        <tr>
                            <td>{{ $loop->iteration + ($feedbacks->currentPage() - 1) * $feedbacks->perPage() }}</td>
                            <td>{{ $feedback->name ?? '-' }}</td>
                            <td>{{ $feedback->email ?? '-' }}</td>
                            <td>{{ Str::limit($feedback->message, 50) }}</td>
                            <td>
                                @if($feedback->is_read)
                                <span class="badge badge-success">Sudah Dibaca</span>
                                @else
                                <span class="badge badge-warning">Belum Dibaca</span>
                                @endif
                            </td>
                            <td>{{ $feedback->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.feedback.edit', $feedback->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($feedback->is_read)
                                    <form action="{{ route('admin.feedback.markAsUnread', $feedback->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-info btn-sm" title="Tandai Belum Dibaca">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                    </form>
                                    @else
                                    <form action="{{ route('admin.feedback.markAsRead', $feedback->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm" title="Tandai Sudah Dibaca">
                                            <i class="fas fa-envelope-open"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <form action="{{ route('admin.feedback.destroy', $feedback->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus feedback ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data feedback.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $feedbacks->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .btn-group .btn,
    .btn-group form {
        margin-right: 5px;
    }

    .btn-group .btn:last-child,
    .btn-group form:last-child {
        margin-right: 0;
    }

    .btn-group form {
        display: inline-block;
    }

</style>
@endsection
