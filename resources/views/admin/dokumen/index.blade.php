<x-admin-layout title="Daftar Dokumen Persyaratan">

    <a href="{{ route('admin.dokumen.create') }}" class="btn btn-primary mb-3">Tambah Dokumen</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokumen</th>
                <th>Keterangan</th>
                <th>Wajib?</th>
                <th style="width:150px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($dokumens as $doc)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $doc->name }}</td>
                <td>{{ $doc->description }}</td>
                <td>
                    @if($doc->is_required)
                        <span class="badge bg-success">Wajib</span>
                    @else
                        <span class="badge bg-secondary">Opsional</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.dokumen.edit', $doc->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.dokumen.destroy', $doc->id) }}" 
                          method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus dokumen ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</x-admin-layout>
