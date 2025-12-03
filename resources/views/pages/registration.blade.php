@extends('layouts.home')

@section('title','Pendaftaran Siswa Baru')

@section('content')
<div class="pt-16 md:pt-20 pb-16">
    <div class="max-w-2xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-8 shadow-lg animate-fadeInUp">
            <h1 class="text-4xl font-bold mb-2">Pendaftaran Siswa Baru</h1>
            <p class="text-lg opacity-90">Bergabunglah dengan SDIT Budi Luhur dan raih masa depan cerah</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white p-8 rounded-lg shadow-lg hover-lift">
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 rounded-lg text-green-700 flex items-start animate-slideInDown">
                <i class="fas fa-check-circle mr-3 mt-1 flex-shrink-0"></i>
                <div>
                    <h3 class="font-semibold">Pendaftaran Berhasil!</h3>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            <form action="{{ route('registration.store') }}" method="post" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Row 1: Full Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-user text-blue-600 mr-2"></i>Nama Lengkap</label>
                    <input type="text" name="full_name" required class="w-full border-2 border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="Masukan nama lengkap" />
                    @error('full_name') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Row 2: Birth Place & Birth Date -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-location-dot text-blue-600 mr-2"></i>Tempat Lahir</label>
                        <input type="text" name="birth_place" required class="w-full border-2 border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="Kota/Kabupaten" />
                        @error('birth_place') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-calendar text-blue-600 mr-2"></i>Tanggal Lahir</label>
                        <input type="date" name="birth_date" required class="w-full border-2 border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" />
                        @error('birth_date') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Row 3: Email & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-envelope text-blue-600 mr-2"></i>Email</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="email@example.com" />
                    @error('email') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-phone text-blue-600 mr-2"></i>Nomor Telepon</label>
                    <input type="tel" name="phone" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="+62 8xx-xxxx-xxxx" />
                    @error('phone') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Row 4: School Origin -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-school text-blue-600 mr-2"></i>Asal Sekolah/TK</label>
                <input type="text" name="school_origin" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="Nama sekolah asal" />
                @error('school_origin') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Row 5: Address -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-map-location-dot text-blue-600 mr-2"></i>Alamat Lengkap</label>
                <textarea name="address" required rows="3" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Provinsi"></textarea>
                @error('address') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Row 6: Status -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-check-double text-blue-600 mr-2"></i>Status Pendaftaran</label>
                <select name="status" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200">
                    <option value="">Pilih Status</option>
                    <option value="calon">Calon Siswa Baru</option>
                    <option value="pindahan">Pindahan dari Sekolah Lain</option>
                </select>
                @error('status') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Row 7: Attachments -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-paperclip text-blue-600 mr-2"></i>Unggah Lampiran (Opsional)</label>
                <p class="text-xs text-gray-500 mb-2">Ijazah, Sertifikat, Foto, atau dokumen penting lainnya (Max 5MB per file)</p>
                <input type="file" name="attachments[]" multiple class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600" />
                @error('attachments.*') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-lg">
                    <i class="fas fa-check-circle mr-2"></i>Kirim Pendaftaran
                </button>
            </div>

            <p class="text-xs text-gray-500 text-center mt-4">
                Dengan mengirimkan form ini, Anda telah setuju dengan syarat dan ketentuan SDIT Budi Luhur
            </p>
        </form>
    </div>

    <!-- Info Box -->
    <div class="mt-8 bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg animate-slideInUp">
        <h3 class="font-bold text-blue-700 mb-2">Informasi Penting</h3>
        <ul class="text-sm text-gray-700 space-y-1">
            <li><i class="fas fa-check text-green-600 mr-2"></i>Kami akan menghubungi Anda dalam 1-2 hari kerja</li>
            <li><i class="fas fa-check text-green-600 mr-2"></i>Dokumen yang diunggah akan diverifikasi</li>
            <li><i class="fas fa-check text-green-600 mr-2"></i>Jadwal tes akan ditentukan setelah pendaftaran diterima</li>
        </ul>
    </div>
    </div>
</div>
@endsection
