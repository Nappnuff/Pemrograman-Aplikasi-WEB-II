<x-admin-layout title="Pengaturan">

@section('content')
<div class="container mt-4">
    <h2>Pengaturan Sekolah</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">

                <div class="mb-3">
                    <label>Nama Sekolah</label>
                    <input type="text" name="school_name" class="form-control"
                        value="{{ $settings->school_name ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" required>{{ $settings->address ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ $settings->email ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Nomor Telp</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ $settings->phone ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Deskripsi Profil Sekolah</label>
                    <textarea name="description" class="form-control" rows="4">{{ $settings->description ?? '' }}</textarea>
                </div>

            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Logo Sekolah</label><br>

                    @if (!empty($settings->logo))
                        <img src="{{ asset('storage/' . $settings->logo) }}" 
                             alt="Logo Sekolah" width="150" class="mb-2">
                    @endif

                    <input type="file" name="logo" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Visi Sekolah</label>
                    <textarea name="vision" class="form-control" rows="3">{{ $settings->vision ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Misi Sekolah</label>
                    <textarea name="mission" class="form-control" rows="3">{{ $settings->mission ?? '' }}</textarea>
                </div>

            </div>
        </div>

        <button class="btn btn-primary mt-3">Simpan Perubahan</button>
    </form>
</div>
</x-admin-layout>

