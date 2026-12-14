
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Masuk - E-Surat Sekolah</title>

    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f6f7fa;
            color: #263449;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--brand);
            padding: 28px 20px;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 45px;
        }

        .brand span {
            color: var(--brand-on-muted);
        }

        .menu-title {
            font-size: 11px;
            color: var(--brand-on-muted);
            margin: 25px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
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

        .menu a.active,
        .menu a:hover {
            background: var(--brand-light);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 35px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .topbar p {
            color: #8290a3;
            font-size: 13px;
            margin-top: 6px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #8290a3;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 13px;
            box-shadow: 0 3px 15px #172b4d0a;
            max-width: 950px;
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .card-description {
            color: #8290a3;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required {
            color: #e05252;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            color: #263449;
            background: white;
        }

        input:focus, textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-focus-ring);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="file"] {
            background: #f8fafc;
        }

        .hint {
            color: #8290a3;
            font-size: 11px;
            margin-top: 7px;
        }

        .error {
            color: #d64242;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fff0f0;
            color: #c03939;
            padding: 14px;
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
            padding-top: 23px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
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
            color: var(--brand);
        }

        @media(max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        @include('partials.brand')

        <div class="menu">
            <div class="menu-title">Menu Utama</div>
            <a href="#">▦ Dashboard</a>
            <a href="{{ route('surat-masuk.index') }}" class="active">✉ Surat Masuk</a>
            <a href="#">↗ Disposisi</a>
            <a href="#">▤ Surat Keluar</a>
            <a href="#">▣ Arsip Surat</a>

            <div class="menu-title">Pengaturan</div>
            <a href="#">♙ Manajemen Pengguna</a>
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <h2>Surat Masuk</h2>
            <p>Sistem Informasi Pengelolaan Surat Menyurat Sekolah</p>
        </div>

        <div class="welcome">
            <h1>Tambah Surat Masuk</h1>
            <p>Masukkan informasi surat yang diterima oleh pihak sekolah.</p>
        </div>

        <section class="card">

            <h3>Formulir Surat Masuk</h3>
            <p class="card-description">
                Lengkapi informasi berikut untuk menyimpan surat masuk.
            </p>

            @if($errors->any())
                <div class="alert">
                    Terdapat kesalahan. Periksa kembali data yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('surat-masuk.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>Nomor Surat <span class="required">*</span></label>
                    <input type="text"
                           name="no_surat"
                           value="{{ old('no_surat') }}"
                           placeholder="Contoh: 001/SM/SD/2026"
                           required>
                    @error('no_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Terima <span class="required">*</span></label>
                    <input type="date"
                           name="tgl_terima"
                           value="{{ old('tgl_terima') }}"
                           required>
                    @error('tgl_terima')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pengirim <span class="required">*</span></label>
                    <input type="text"
                           name="pengirim"
                           value="{{ old('pengirim') }}"
                           placeholder="Nama instansi atau pengirim"
                           required>
                    @error('pengirim')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Perihal <span class="required">*</span></label>
                    <input type="text"
                           name="perihal"
                           value="{{ old('perihal') }}"
                           placeholder="Perihal surat"
                           required>
                    @error('perihal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>File Surat <span class="required">*</span></label>
                    <input type="file"
                           name="file_surat"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>
                    <p class="hint">Format PDF, JPG, JPEG, PNG. Maksimal 2 MB.</p>
                    @error('file_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <a href="{{ route('surat-masuk.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Surat
                    </button>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
