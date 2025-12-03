<x-admin-layout title="Manajemen Kontak">
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Kontak</h1>
            <a href="{{ route('admin.contact.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Kontak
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Kontak</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Telepon</th>
                                <th width="20%">Email</th>
                                <th width="25%">Alamat</th>
                                <th width="25%">Peta Lokasi</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $contact)
                            <tr>
                                <td class="align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">{{ $contact->phone }}</td>
                                <td class="align-middle">{{ $contact->email }}</td>
                                <td class="align-middle">{{ Str::limit($contact->address, 50) }}</td>
                                <td class="align-middle">
                                    @if($contact->map_embed)
                                    <div class="map-container" style="width: 100%; height: 120px; overflow: hidden; border-radius: 8px; border: 1px solid #dee2e6;">
                                        <div style="width: 100%; height: 100%; transform: scale(0.8); transform-origin: 0 0;">
                                            {!! $contact->map_embed !!}
                                        </div>
                                    </div>
                                    @else
                                    <span class="badge badge-secondary">Tidak ada peta</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex flex-column gap-1">
                                        <a href="{{ route('admin.contact.edit', $contact->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.contact.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Tidak ada data kontak</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .map-container iframe {
            width: 100% !important;
            height: 150px !important;
            border: none !important;
            border-radius: 8px;
        }

        .map-container {
            position: relative;
        }

        .map-container>div {
            position: relative;
        }

    </style>
</x-admin-layout>
