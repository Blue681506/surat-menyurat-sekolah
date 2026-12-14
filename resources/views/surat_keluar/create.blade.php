
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Keluar - E-Surat Sekolah</title>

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
            color: #26364d;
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
            margin-bottom: 40px;
            padding-left: 12px;
        }

        .menu-title {
            font-size: 12px;
            color: var(--brand-on-muted);
            margin: 25px 12px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: var(--brand-on-soft);
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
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
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 25px;
            color: var(--brand);
        }

        .user {
            background: white;
            padding: 11px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            max-width: 850px;
        }

        .card-header {
            border-bottom: 1px solid var(--brand-tint-border);
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .card-header h3 {
            color: var(--brand);
            font-size: 20px;
            margin-bottom: 7px;
        }

        .card-header p {
            color: #8492a6;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
            color: #34445c;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        input:focus,
        textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(52,120,201,.10);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input[type="file"] {
            background: var(--brand-surface);
            padding: 12px;
        }

        .hint {
            font-size: 12px;
            color: #8492a6;
            margin-top: 7px;
        }

        .error {
            color: #dc4545;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            padding: 13px 16px;
            background: #fff0f0;
            color: #c03939;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            border-top: 1px solid var(--brand-tint-border);
            padding-top: 22px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-back {
            background: var(--brand-tint);
            color: #53647c;
        }

        .btn-submit {
            background: var(--brand);
            color: white;
        }

        .btn-submit:hover {
            background: var(--brand-dark);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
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
            <a href="{{ route('surat-keluar.index') }}" class="active">Surat Keluar</a>
            <a href="{{ route('arsip.index') }}">Arsip Surat</a>
        </nav>

        @if(auth()->user()->role === 'admin')
            <div class="menu-title">Pengaturan</div>
            <nav class="menu">
                <a href="{{ route('manajemen-pengguna.index') }}">Manajemen Pengguna</a>
            </nav>
        @endif
    </aside>

    <main class="main">

        <div class="topbar">
            <h2>Tambah Surat Keluar</h2>

            <div class="user">
                {{ auth()->user()->nama }}
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <h3>Formulir Surat Keluar</h3>
                <p>Masukkan informasi surat keluar dan unggah dokumen surat.</p>
            </div>

            @if($errors->any())
                <div class="alert">
                    <strong>Periksa kembali formulir:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('surat-keluar.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="tujuan">Tujuan Surat</label>
                    <input
                        type="text"
                        id="tujuan"
                        name="tujuan"
                        value="{{ old('tujuan') }}"
                        placeholder="Contoh: Dinas Pendidikan"
                        required
                    >
                    @error('tujuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="perihal">Perihal Surat</label>
                    <textarea
                        id="perihal"
                        name="perihal"
                        placeholder="Masukkan perihal surat..."
                        required
                    >{{ old('perihal') }}</textarea>
                    @error('perihal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tgl_surat">Tanggal Surat</label>
                    <input
                        type="date"
                        id="tgl_surat"
                        name="tgl_surat"
                        value="{{ old('tgl_surat') }}"
                        required
                    >
                    @error('tgl_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="file_surat">Upload File Surat</label>
                    <input
                        type="file"
                        id="file_surat"
                        name="file_surat"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                    >
                    <p class="hint">Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.</p>
                    @error('file_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Simpan Surat
                    </button>
                </div>

            </form>
        </div>

    </main>

</body>
</html>
