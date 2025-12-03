@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Pengaturan Sekolah</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update', $settings->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">

                <div class="mb-3">
                    <label>Nama Sekolah</label>
                    <input type="text" name="school_name" class="form-control"
                        value="{{ old('school_name', $settings->school_name) }}" required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" required>{{ old('address', $settings->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $settings->email) }}">
                </div>

                <div class="mb-3">
                    <label>Nomor Telp</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $settings->phone) }}">
                </div>

                <div class="mb-3">
                    <label>Deskripsi Profil Sekolah</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $settings->description) }}</textarea>
                </div>

            </div>

            <div class="col-md-6">

                <div class="mb-3">
                    <label>Logo Sekolah</label><br>

                    @if ($settings->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}" 
                             alt="Logo Sekolah" width="150" class="mb-2">
                    @endif

                    <input type="file" name="logo" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Visi Sekolah</label>
                    <textarea name="vision" class="form-control" rows="3">{{ old('vision', $settings->vision) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Misi Sekolah</label>
                    <textarea name="mission" class="form-control" rows="3">{{ old('mission', $settings->mission) }}</textarea>
                </div>

            </div>
        </div>

        <button class="btn btn-primary mt-3">Simpan Perubahan</button>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
