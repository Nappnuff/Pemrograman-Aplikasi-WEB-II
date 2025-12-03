<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }}</title>

    <style>
        body { font-family: Arial; display: flex; margin: 0; }
        .sidebar {
            width: 250px;
            background: #1f2937;
            height: 100vh;
            padding: 20px;
            color: white;
        }
        .sidebar a {
            display: block;
            color: white;
            margin: 10px 0;
            text-decoration: none;
            padding: 8px;
            background: #374151;
            border-radius: 5px;
        }
        .sidebar a:hover { background: #4b5563; }

        .content {
            flex: 1;
            padding: 30px;
            background: #111827;
            color: white;
        }
    </style>

</head>
<body>

    <!-- Sidebar Admin -->
    <div class="sidebar">
        <h2>ADMIN PANEL</h2>

        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.teachers.index') }}">👨‍🏫 Data Guru</a>
        <a href="{{ route('admin.students.index') }}">🎓 Data Siswa</a>
        <a href="{{ route('admin.news.index') }}">📰 Berita</a>
        <a href="{{ route('admin.developer.index') }}"> Pengembang</a>
        <a href="{{ route('admin.agenda.index') }}"> Agenda</a>
        <a href="{{ route('admin.settings.index') }}">⚙️ Pengaturan</a>
        <a href="{{ route('admin.admin.index') }}">⚙️ Profil Admin</a>
        <a href="{{ route('admin.registration.index') }}">⚙️ Pendaftaran</a>
        <a href="{{ route('admin.feedback.index') }}">⚙️ Feedback</a>
        <a href="{{ route('admin.contact.index') }}">⚙️ Kontak</a>
        <a href="{{ route('admin.mapel.index') }}">⚙️ Mata Pelajaran</a>
        <a href="{{ route('admin.dokumen.index') }}">⚙️ Dokumen Pendaftaran</a>






        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button style="margin-top: 20px; background:#ef4444; 
                padding:10px; width:100%; border:none; color:white;">
                Logout
            </button>
        </form>
    </div>

    <!-- Konten Halaman -->
    <div class="content">
        {{ $slot }}
    </div>

</body>
</html>

