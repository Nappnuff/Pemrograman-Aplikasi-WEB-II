<x-admin-layout title="Edit Developer">
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Developer</h1>
            <a href="{{ route('admin.developer.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Developer</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.developer.update', $developer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $developer->name) }}" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="role">Role *</label>
                                <input type="text" class="form-control @error('role') is-invalid @enderror" id="role" name="role" value="{{ old('role', $developer->role) }}" required>
                                @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control @error('contact.email') is-invalid @enderror" id="email" name="contact[email]" value="{{ old('contact.email', $developer->contact['email'] ?? '') }}">
                                @error('contact.email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">Telepon</label>
                                <input type="text" class="form-control @error('contact.phone') is-invalid @enderror" id="phone" name="contact[phone]" value="{{ old('contact.phone', $developer->contact['phone'] ?? '') }}">
                                @error('contact.phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="photo_path">Foto</label>

                                <!-- Current Photo - PERBAIKAN: gunakan asset() -->
                                @if($developer->photo_path)
                                <div class="mb-3">
                                    <label>Foto Saat Ini:</label>
                                    <div>
                                        <img src="{{ asset('storage/' . $developer->photo_path) }}" alt="{{ $developer->name }}" class="img-thumbnail" style="max-width: 200px;">
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1">
                                        <label class="form-check-label text-danger" for="remove_photo">
                                            Hapus foto saat ini
                                        </label>
                                    </div>
                                </div>
                                @endif

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('photo_path') is-invalid @enderror" id="photo_path" name="photo_path" accept="image/*">
                                    <label class="custom-file-label" for="photo_path">
                                        {{ $developer->photo_path ? 'Ganti file...' : 'Pilih file...' }}
                                    </label>
                                    @error('photo_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    Format: JPEG, PNG, JPG, GIF. Maksimal: 2MB
                                </small>
                                <div class="mt-2">
                                    <img id="photoPreview" src="#" alt="Preview" class="img-thumbnail mt-2" style="display: none; max-width: 200px;">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bio">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="5">{{ old('bio', $developer->bio) }}</textarea>
                                @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('admin.developer.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Preview photo before upload
        document.getElementById('photo_path').addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(file);

                // Update file label
                const label = document.querySelector('.custom-file-label');
                label.textContent = file.name;
            }
        });

        // Bootstrap file input label
        document.addEventListener('DOMContentLoaded', function() {
            bsCustomFileInput.init();
        });

    </script>
    @endpush
</x-admin-layout>
