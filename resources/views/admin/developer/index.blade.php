<x-admin-layout title="Daftar Developer">
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Daftar Developer</h1>
            <a href="{{ route('admin.developer.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Developer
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
                <h6 class="m-0 font-weight-bold text-primary">Data Developer</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="18%">Foto</th>
                                <th width="18%">Nama</th>
                                <th width="15%">Role</th>
                                <th width="25%">Email</th>
                                <th width="15%">Telepon</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($developers as $developer)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @if($developer->photo_path)
                                    <img src="{{ asset('storage/' . $developer->photo_path) }}" alt="{{ $developer->name }}" style="width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 1px solid #dee2e6; margin: 10px 0;">
                                    @else
                                    <div style="width: 140px; height: 140px; border-radius: 50%; background: #6c757d; display: inline-flex; align-items: center; justify-content: center; color: white; border: 1px solid #dee2e6; margin: 10px 0;">
                                        <i class="fas fa-user fa-lg"></i>
                                    </div>
                                    @endif
                                </td>
                                <td class="align-middle">{{ $developer->name }}</td>
                                <td class="align-middle">{{ $developer->role }}</td>
                                <td class="align-middle">{{ $developer->contact['email'] ?? '-' }}</td>
                                <td class="align-middle">{{ $developer->contact['phone'] ?? '-' }}</td>
                                <td class="text-center align-middle">
                                    <a href="{{ route('admin.developer.edit', $developer->id) }}" class="btn btn-outline-warning btn-sm mb-1" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.developer.destroy', $developer->id) }}" method="POST" class="d-inline-block mb-1" onsubmit="return confirm('Hapus developer {{ $developer->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach

                            @if($developers->count() == 0)
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-database fa-2x mb-2 d-block"></i>
                                    Tidak ada data developer.
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
