<x-admin-layout title="Dashboard">

    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .page-header-title {
            font-size: 22px;
            font-weight: 600;
        }

        .page-header-sub {
            font-size: 13px;
            color: #9ca3af;
            margin-top: 4px;
        }

        .page-header-badge {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 999px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #ecfdf5;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            position: relative;
            background: radial-gradient(circle at top left, #1f2937, #020617);
            border-radius: 12px;
            padding: 15px;
            flex: 1;
            min-width: 180px;
            border: 1px solid #374151;
            overflow: hidden;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.35);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.25), transparent 55%);
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.45);
            border-color: #4b5563;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .card-value {
            margin-top: 8px;
            font-size: 26px;
            font-weight: 700;
        }

        .card-sub {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .card-icon {
            font-size: 22px;
            margin-bottom: 4px;
            opacity: 0.85;
        }

        .section-title {
            margin-top: 10px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .quick-links a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #111827;
            border: 1px solid #1f2937;
            color: #e5e7eb;
            font-size: 12px;
            text-decoration: none;
            transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
        }

        .quick-links a span.icon {
            font-size: 16px;
        }

        .quick-links a span.text {
            flex: 1;
        }

        .quick-links a:hover {
            background: #1f2937;
            border-color: #4b5563;
            transform: translateY(-2px);
        }

    </style>

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <div class="page-header-title">Dashboard Admin</div>
            <div class="page-header-sub">
                Ringkasan singkat aktivitas dan menu cepat pengelolaan website sekolah.
            </div>
        </div>
        <div class="page-header-badge">
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- STAT CARDS (opsional: sesuaikan dengan data di controller) --}}
    <div class="cards">
        <div class="card">
            <div class="card-icon">👨‍🏫</div>
            <div class="card-label">Total Guru</div>
            <div class="card-value">{{ $totalTeachers ?? 0 }}</div>
            <div class="card-sub">Guru terdata di sistem</div>
        </div>

        <div class="card">
            <div class="card-icon">🎓</div>
            <div class="card-label">Total Siswa</div>
            <div class="card-value">{{ $totalStudents ?? 0 }}</div>
            <div class="card-sub">Siswa aktif terdaftar</div>
        </div>

        <div class="card">
            <div class="card-icon">📰</div>
            <div class="card-label">Berita Terpublikasi</div>
            <div class="card-value">{{ $totalNews ?? 0 }}</div>
            <div class="card-sub">Artikel sudah tayang</div>
        </div>
    </div>

    {{-- QUICK MENU --}}
    <h3 class="section-title">Quick Menu</h3>
    <div class="quick-links">
        <a href="{{ route('admin.teachers.index') }}">
            <span class="icon">👨‍🏫</span>
            <span class="text">Data Guru</span>
        </a>

        <a href="{{ route('admin.students.index') }}">
            <span class="icon">🎓</span>
            <span class="text">Data Siswa</span>
        </a>

        <a href="{{ route('admin.news.index') }}">
            <span class="icon">📰</span>
            <span class="text">Berita Sekolah</span>
        </a>

        <a href="{{ route('admin.agenda.index') }}">
            <span class="icon">📋</span>
            <span class="text">Agenda & Kegiatan</span>
        </a>

        <a href="{{ route('admin.registration.index') }}">
            <span class="icon">📝</span>
            <span class="text">Pendaftaran Siswa</span>
        </a>

        <a href="{{ route('admin.feedback.index') }}">
            <span class="icon">💬</span>
            <span class="text">Feedback Pengunjung</span>
        </a>

        <a href="{{ route('admin.developer.index') }}">
            <span class="icon">👥</span>
            <span class="text">Tim Developer</span>
        </a>

        <a href="{{ route('admin.settings.index') }}">
            <span class="icon">⚙</span>
            <span class="text">Pengaturan Website</span>
        </a>

        <a href="{{ route('admin.contact.index') }}">
            <span class="icon">📞</span>
            <span class="text">Kontak Sekolah</span>
        </a>

        <a href="{{ route('admin.mapel.index') }}">
            <span class="icon">📚</span>
            <span class="text">Mata Pelajaran</span>
        </a>
    </div>

</x-admin-layout>
