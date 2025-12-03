<x-admin-layout title="Edit Siswa">

    <div class="card">
        <div class="card-header">
            <h2>Edit Data Siswa</h2>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="class" value="{{ old('class', $student->class) }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3">{{ old('address', $student->address) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            @if($student->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto {{ $student->name }}" width="80" height="80" style="object-fit: cover; border-radius: 8px;">
                                <div class="form-text">Foto saat ini</div>
                            </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah foto.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
