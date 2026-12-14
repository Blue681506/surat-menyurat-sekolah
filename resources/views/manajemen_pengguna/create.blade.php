
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - E-Surat</title>

    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fc;
            color: #263445;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: var(--brand);
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--brand-on-soft);
            margin-bottom: 35px;
        }

        .menu-title {
            font-size: 11px;
            color: var(--brand-on-muted);
            margin: 22px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: var(--brand-on-soft);
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--brand-light);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h2 {
            color: var(--brand);
            font-size: 22px;
        }

        .user-info {
            font-size: 13px;
            color: #64748b;
        }

        .welcome {
            background: var(--brand-gradient);
            color: white;
            padding: 25px 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 8px;
            font-size: 22px;
        }

        .welcome p {
            font-size: 13px;
            color: var(--brand-on-soft);
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            max-width: 850px;
        }

        .form-card h3 {
            color: var(--brand);
            margin-bottom: 22px;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #34445a;
        }

        input, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(52,120,197,0.10);
        }

        .hint {
            font-size: 11px;
            color: #8492a6;
            margin-top: 6px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--brand);
            color: white;
        }

        .btn-primary:hover {
            background: var(--brand-dark);
        }

        .btn-secondary {
            background: var(--brand-tint);
            color: #34445a;
        }

        .btn-secondary:hover {
            background: var(--brand-tint-strong);
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .topbar {
                gap: 12px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    @include('partials.brand')

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('surat-masuk.index') }}">Surat Masuk</a>
        <a href="{{ route('disposisi.index') }}">Disposisi</a>
        <a href="{{ route('surat-keluar.index') }}">Surat Keluar</a>
        <a href="{{ route('arsip.index') }}">Arsip Surat</a>
        <a href="{{ route('manajemen-pengguna.index') }}" class="active">Manajemen Pengguna</a>
    </nav>

    <div class="menu-title">Pengaturan</div>

    <nav class="menu">
        <a href="#" onclick="if (confirm('Apakah kamu yakin ingin logout?')) { document.getElementById('logoutForm').submit(); } return false;">
            Logout
        </a>
    </nav>

    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Tambah Pengguna</h2>

        <div class="user-info">
            {{ auth()->user()->nama }} |
            {{ strtoupper(auth()->user()->role) }}
        </div>
    </div>

    <section class="welcome">
        <h2>Tambah Pengguna Baru</h2>
        <p>Masukkan informasi akun pengguna untuk sistem E-Surat Sekolah.</p>
    </section>

    <section class="form-card">

        <h3>Formulir Data Pengguna</h3>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('manajemen-pengguna.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <div class="form-group full">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    <div class="hint">Password minimal 8 karakter.</div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="role">Role Pengguna</label>
                    <select id="role" name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="tu" {{ old('role') == 'tu' ? 'selected' : '' }}>Tata Usaha</option>
                        <option value="kepsek" {{ old('role') == 'kepsek' ? 'selected' : '' }}>Kepala Sekolah</option>
                        <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Akun</label>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-primary">
                    Simpan Pengguna
                </button>

                <a href="{{ route('manajemen-pengguna.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>
