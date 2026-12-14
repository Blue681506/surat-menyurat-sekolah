
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Disposisi - E-Surat Sekolah</title>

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
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--brand);
            color: white;
            padding: 28px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 12px;
            color: var(--brand-on-soft);
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 11px;
            color: var(--brand-on-muted);
            margin: 25px 10px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            color: var(--brand-on-soft);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a:hover {
            background: var(--brand-light);
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 24px;
        }

        .content-box {
            background: white;
            padding: 28px;
            border-radius: 12px;
            max-width: 800px;
            box-shadow: 0 3px 15px #00000008;
        }

        .content-box h3 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--brand);
            color: white;
        }

        .btn-secondary {
            background: var(--brand-tint);
            color: #334155;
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
            <a href="#">Surat Keluar</a>
            <a href="#">Arsip Surat</a>
        </nav>
    </aside>

    <main class="main">

        <div class="topbar">
            <h2>Tambah Disposisi</h2>
        </div>

        <section class="content-box">

            <h3>Formulir Disposisi Surat</h3>

            <form action="{{ route('disposisi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Surat Masuk</label>

                    <select name="id_surat_m" required>
                        <option value="">-- Pilih Surat Masuk --</option>

                        @foreach ($suratMasuk as $surat)
                            <option value="{{ $surat->id_surat_m }}"
                                {{ old('id_surat_m') == $surat->id_surat_m ? 'selected' : '' }}>
                                {{ $surat->no_surat }} - {{ $surat->perihal }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_surat_m')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Penerima Disposisi</label>

                    <select name="id_penerima" required>
                        <option value="">-- Pilih Guru/Staf --</option>

                        @foreach ($penerima as $user)
                            <option value="{{ $user->id_user }}"
                                {{ old('id_penerima') == $user->id_user ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_penerima')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Isi Instruksi Disposisi</label>

                    <textarea name="isi_disposisi" required
                        placeholder="Tuliskan instruksi atau arahan...">{{ old('isi_disposisi') }}</textarea>

                    @error('isi_disposisi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Disposisi</label>

                    <input type="date" name="tgl_disposisi"
                        value="{{ old('tgl_disposisi', date('Y-m-d')) }}" required>

                    @error('tgl_disposisi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Batas Tindak Lanjut</label>

                    <input type="date" name="batas_tindak_lanjut"
                        value="{{ old('batas_tindak_lanjut') }}">

                    @error('batas_tindak_lanjut')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <button type="submit" class="btn btn-primary">
                        Simpan Disposisi
                    </button>

                    <a href="{{ route('disposisi.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
