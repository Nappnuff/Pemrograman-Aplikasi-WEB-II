<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SDIT Budi Luhur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0066CC;
            --primary-pink: #D41159;
            --dark-blue: #004999;
        }

        body {
            background-color: #ffffff;
        }

        .navbar-primary {
            background: linear-gradient(135deg, #0066CC 0%, #004999 100%);
        }

        .navbar-primary:hover {
            background-color: #004999;
        }

        .btn-primary {
            background-color: #0066CC;
        }

        .btn-primary:hover {
            background-color: #004999;
        }

        .btn-cta {
            background-color: #D41159;
        }

        .btn-cta:hover {
            background-color: #a0083f;
        }

        .card-shadow {
            box-shadow: 0 2px 8px rgba(0, 102, 204, 0.1);
        }

        .text-primary {
            color: #0066CC;
        }

        .text-accent {
            color: #D41159;
        }

        .border-primary {
            border-color: #0066CC;
        }

        /* Animations */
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .animate-slideInLeft {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        .animate-slideInRight {
            animation: slideInRight 0.6s ease-out forwards;
        }

        .animate-pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }

        .animate-scaleIn {
            animation: scaleIn 0.5s ease-out forwards;
        }

        /* Stagger animation delays */
        .animate-delay-100 {
            animation-delay: 0.1s;
        }

        .animate-delay-200 {
            animation-delay: 0.2s;
        }

        .animate-delay-300 {
            animation-delay: 0.3s;
        }

        .animate-delay-400 {
            animation-delay: 0.4s;
        }

        /* Hover effects */
        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 16px rgba(0, 102, 204, 0.2) !important;
        }

        /* Pink accent lines */
        .accent-pink {
            border-color: #D41159;
        }

        .bg-pink-light {
            background-color: #FFF5FA;
        }

    </style>
</head>
<body class="bg-white">
    <!-- Navigation -->
    <nav class="navbar-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/LOGO SDIT BUDI LUHUR TERBARU (1).png') }}" alt="Logo SDIT" class="h-12">
                    <div>
                        <span class="text-lg font-bold block">SDIT Budi Luhur</span>
                        <span class="text-xs opacity-90\">Pendidikan Berkualitas</span>
                    </div>
                </div>

                <div class="hidden md:flex space-x-6 font-medium">
                    <a href="{{ route('home') }}" class="hover:opacity-80 {{ request()->is('home') || request()->is('/') ? 'border-b-2 border-white pb-1' : '' }}">Home</a>
                    <a href="{{ route('profile') }}" class="hover:opacity-80 {{ request()->is('profile') || request()->is('profil') ? 'border-b-2 border-white pb-1' : '' }}">Profil</a>
                    <a href="{{ route('agenda.index') }}" class="hover:opacity-80 {{ request()->is('agenda') ? 'border-b-2 border-white pb-1' : '' }}">Agenda</a>
                    <a href=" {{ route('mapel.index') }}" class="hover:opacity-80 {{ request()->is('mapel') ? 'border-b-2 border-white pb-1' : '' }}">Mapel</a>
                    <a href="{{ route('contact') }}" class="hover:opacity-80 {{ request()->is('contact') || request()->is('kontak') ? 'border-b-2 border-white pb-1' : '' }}">Kontak</a>
                </div>

                <a href="{{ route('registration.create') }}" class="btn-cta text-white px-6 py-2 rounded font-semibold hover:opacity-90">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="navbar-primary text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <!-- Logo & About -->
                <div class="flex items-start space-x-4">
                    <img src="{{ asset('images/LOGO SDIT BUDI LUHUR TERBARU (1).png') }}" alt="Logo" class="h-16 flex-shrink-0">
                    <div>
                        <h4 class="font-bold mb-1">SDIT Budi Luhur</h4>
                        <p class="text-sm opacity-90">Sekolah Dasar Islam Terpadu yang berkomitmen membentuk generasi berkarakter dan berprestasi.</p>
                    </div>
                </div>

                <!-- Menu -->
                <div>
                    <h4 class="font-bold mb-3">Menu</h4>
                    <ul class="space-y-1 text-sm opacity-90">
                        <li><a href="{{ route('home') }}" class="hover:opacity-100 transition">Home</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:opacity-100 transition">Profil</a></li>
                        <li><a href="{{ route('agenda.index') }}" class="hover:opacity-100 transition">Agenda</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:opacity-100 transition">Kontak</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold mb-3">Kontak</h4>
                    <p class="text-sm opacity-90"><i class="fas fa-phone mr-2"></i>+62 812-3456-7890</p>
                    <p class="text-sm opacity-90"><i class="fas fa-envelope mr-2"></i>info@budiluhur.sch.id</p>
                    <div class="flex space-x-3 mt-3">
                        <a href="#" class="text-white hover:opacity-70 transition"><i class="fab fa-facebook text-lg"></i></a>
                        <a href="#" class="text-white hover:opacity-70 transition"><i class="fab fa-instagram text-lg"></i></a>
                        <a href="#" class="text-white hover:opacity-70 transition"><i class="fab fa-youtube text-lg"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white border-opacity-20 pt-4 text-center text-xs opacity-80">
                <p>&copy; 2024 SDIT Budi Luhur. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
