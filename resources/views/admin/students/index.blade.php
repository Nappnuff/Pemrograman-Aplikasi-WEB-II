<x-admin-layout title="Daftar Siswa">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Siswa</h1>
        <a href="{{ route('admin.students.create') }}" class="btn btn-primary">Tambah Siswa</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($s->photo)
                            <img src="{{ asset('storage/' . $s->photo) }}" alt="Foto {{ $s->name }}" width="50" height="50" style="object-fit: cover; border-radius: 50%;">
                            @else
                            <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            @endif
                        </td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->class }}</td>
                        <td>{{ $s->email ?? '-' }}</td>
                        <td>{{ $s->address ? Str::limit($s->address, 30) : '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.students.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.students.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
