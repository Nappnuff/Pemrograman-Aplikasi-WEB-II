<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* quick inline styles for simplicity */
        .header {
            background: #0d6efd;
            color: #fff;
            padding: 12px 16px
        }

        .container {
            max-width: 1000px;
            margin: 18px auto;
            padding: 0 16px
        }

        .nav-right a {
            color: #fff;
            margin-left: 12px;
            text-decoration: none
        }

        .footer {
            background: #f5f5f5;
            padding: 16px;
            margin-top: 40px
        }

    </style>
</head>
<body>
    <header class="header">
        <div class="container" style="display:flex;align-items:center;justify-content:space-between">
            <div><a href="{{ route('home') }}" style="color:#fff;font-weight:700;text-decoration:none"><img src="{{ asset('images/LOGO SDIT BUDI LUHUR TERBARU (1).png') }}" style="height:45px;" alt="Logo SDIT"> </a></div>
            <nav>
                <a href="{{ route('home') }}" style="color:#fff;margin-right:12px">Home</a>
                <a href="{{ route('agenda.index') }}" style="color:#fff;margin-right:12px">Agenda</a>
                <a href="{{ route('profile') }}" style="color:#fff;margin-right:12px">Profil</a>
                <a href="{{ route('contact') }}" style="color:#fff;margin-right:12px">Contact</a>
                <a href="{{ route('registration.create') }}" style="color:#fff;margin-left:18px;font-weight:700">Pendaftaran</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
        <div style="background:#e6ffed;border:1px solid #c6f6d5;padding:8px;margin-bottom:12px">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p><strong>Menu:</strong> Home · Agenda · Profil · Contact · Pendaftaran</p>
            <p><strong>Keunggulan singkat:</strong> Lingkungan belajar kondusif, guru berpengalaman, fasilitas memadai.</p>
            <p><strong>Contact:</strong> email@example.com · +62 812-3456-7890</p>
        </div>
    </footer>
</body>
</html>
