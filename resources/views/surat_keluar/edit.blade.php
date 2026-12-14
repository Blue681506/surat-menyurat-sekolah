
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Keluar - E-Surat Sekolah</title>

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
            color: #26354d;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--brand);
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-desc {
            font-size: 12px;
            color: var(--brand-on-soft);
            margin-bottom: 35px;
        }

        .menu-title {
            font-size: 11px;
            color: var(--brand-on-muted);
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: var(--brand-on-soft);
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--brand-light);
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
            color: var(--brand);
        }

        .user-info {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            font-size: 13px;
        }

        .hero {
            background: var(--brand-gradient);
            color: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 24px;
            margin-bottom: 9px;
        }

        .hero p {
            color: var(--brand-on-soft);
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card h3 {
            color: var(--brand);
            font-size: 19px;
            margin-bottom: 8px;
        }

        .description {
            color: #7b8798;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #34445d;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"] {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(52,121,199,.1);
        }

        .current-file {
            margin-top: 10px;
            padding: 12px;
            background: #f3f6fc;
            border-radius: 8px;
            font-size: 13px;
        }

        .current-file a {
            color: var(--brand);
            text-decoration: none;
            font-weight: bold;
        }

        .hint {
            font-size: 12px;
            color: #8491a3;
            margin-top: 7px;
        }

        .revision {
            padding: 15px;
            background: #fff8e8;
            border-left: 4px solid #e5a323;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 13px;
            color: #775315;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error {
            background: #fdeaea;
            color: #a52b2b;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-save {
            background: var(--brand);
            color: white;
        }

        .btn-cancel {
            background: var(--brand-tint);
            color: #42536b;
        }

        .btn:hover {
            opacity: .9;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        @include('partials.brand')

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('surat-masuk.index') }}">Surat Masuk</a>
            <a href="{{ route('disposisi.index') }}">Disposisi</a>
            <a href="{{ route('surat-keluar.index') }}" class="active">Surat Keluar</a>
            <a href="{{ route('arsip.index') }}">Arsip Surat</a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h2>Edit Surat Keluar</h2>
                <p style="font-size:13px;color:#8793a4;margin-top:6px;">
                    Perbarui data surat keluar sekolah
                </p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->nama }}</strong>
                <span style="color:#8491a3;">
                    | {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>
        </div>

        <section class="hero">
            <h1>Perbaikan Surat Keluar</h1>
            <p>
                Periksa dan perbarui informasi surat sesuai catatan revisi
                dari Kepala Sekolah.
            </p>
        </section>

        <section class="card">
            <h3>Formulir Edit Surat</h3>
            <p class="description">
                Lengkapi perubahan data surat sebelum mengajukannya kembali.
            </p>

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul style="margin:8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($surat->catatan_revisi)
                <div class="revision">
                    <strong>Catatan Revisi Kepala Sekolah:</strong>
                    <p style="margin-top:7px;">
                        {{ $surat->catatan_revisi }}
                    </p>
                </div>
            @endif

            <form action="{{ route('surat-keluar.update', $surat->id_surat_k) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Tujuan Surat</label>
                    <input
                        type="text"
                        name="tujuan"
                        value="{{ old('tujuan', $surat->tujuan) }}"
                        placeholder="Masukkan tujuan surat"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Perihal Surat</label>
                    <input
                        type="text"
                        name="perihal"
                        value="{{ old('perihal', $surat->perihal) }}"
                        placeholder="Masukkan perihal surat"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Tanggal Surat</label>
                    <input
                        type="date"
                        name="tgl_surat"
                        value="{{ old('tgl_surat', $surat->tgl_surat->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>File Surat Saat Ini</label>
                    <div class="current-file">
                        <a href="{{ asset('storage/' . $surat->file_surat) }}"
                           target="_blank">
                            Lihat File Surat
                        </a>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ganti File Surat (Opsional)</label>
                    <input
                        type="file"
                        name="file_surat"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >
                    <p class="hint">
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                        Kosongkan jika tidak ingin mengganti file.
                    </p>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('surat-keluar.index') }}"
                       class="btn btn-cancel">
                        Kembali
                    </a>
                </div>

            </form>
        </section>

    </main>

</body>
</html>
