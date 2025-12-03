@extends('layouts.home')

@section('title','Kontak Kami')

@section('content')
<div class="pt-16 md:pt-20 pb-16">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-12 shadow-lg animate-fadeInUp">
            <h1 class="text-4xl font-bold mb-2">Hubungi Kami</h1>
            <p class="text-lg opacity-90">Kami siap menjawab pertanyaan dan mendengarkan masukan Anda</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Contact Information & Map -->
            <div class="space-y-8">
                <!-- Contact Information -->
                <div class="bg-white p-8 rounded-lg shadow-lg hover-lift animate-slideInLeft">
                    <h2 class="text-2xl font-bold text-blue-600 mb-6 border-b-2 border-red-600 pb-3">Informasi Kontak</h2>

                    @if(!empty($contact))
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-phone text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Telepon</h3>
                                <p class="text-gray-600">{{ $contact->phone ?? '+62 812-3456-7890' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-red-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-envelope text-red-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Email</h3>
                                <p class="text-gray-600">{{ $contact->email ?? 'info@budiluhur.sch.id' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Alamat</h3>
                                <p class="text-gray-600">{{ $contact->address ?? 'Jalan Pendidikan, Jakarta Selatan' }}</p>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-phone text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Telepon</h3>
                                <p class="text-gray-600">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-red-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-envelope text-red-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Email</h3>
                                <p class="text-gray-600">info@budiluhur.sch.id</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Alamat</h3>
                                <p class="text-gray-600">Jalan Pendidikan, Jakarta Selatan</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="font-semibold text-gray-800 mb-4">Jam Operasional</h3>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li><span class="font-medium">Senin - Jumat:</span> 07:00 - 16:00</li>
                            <li><span class="font-medium">Sabtu:</span> 07:00 - 12:00</li>
                            <li><span class="font-medium">Minggu:</span> Tutup</li>
                        </ul>
                    </div>
                </div>

                <!-- Map Embed -->
                <div class="bg-white p-8 rounded-lg shadow-lg hover-lift animate-slideInLeft">
                    <h2 class="text-2xl font-bold text-blue-600 mb-6 border-b-2 border-red-600 pb-3">Lokasi Kami</h2>

                    @if(!empty($contact) && $contact->map_embed)
                    <div class="rounded-lg overflow-hidden shadow-md">
                        {!! $contact->map_embed !!}
                    </div>
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Gunakan kontrol pada peta untuk melihat lokasi lebih detail
                    </p>
                    @else

                    <div class="rounded-lg overflow-hidden shadow-md">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.81956135068644!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e83956a7cc74!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1632977664542!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        Lokasi sekolah di Jakarta
                    </p>
                    @endif
                </div>
            </div>

            <!-- Feedback Form -->
            <div>
                <div class="bg-white p-8 rounded-lg shadow-lg hover-lift animate-slideInRight">
                    <h2 class="text-2xl font-bold text-blue-600 mb-6 border-b-2 border-red-600 pb-3">Kirim Pesan</h2>

                    @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 rounded text-green-700">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('contact.feedback') }}" method="post" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Nama Anda" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Email Anda" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                            <textarea name="message" required rows="6" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-red-600 text-white font-semibold py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Style untuk iframe Google Maps */
    iframe {
        border-radius: 8px;
    }

    /* Animasi */
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out;
    }

    .animate-slideInLeft {
        animation: slideInLeft 0.6s ease-out;
    }

    .animate-slideInRight {
        animation: slideInRight 0.6s ease-out;
    }

    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

</style>
@endsection
