
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Masuk</title>

    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--brand);
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
            font-size: 21px;
        }

        .sidebar a {
            display: block;
            color: var(--brand-on-soft);
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: var(--brand-light);
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .topbar p {
            color: #64748b;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 850px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .current-file {
            margin-top: 10px;
            font-size: 14px;
        }

        .current-file a {
            color: var(--brand);
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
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

        <a href="/">Dashboard</a>
        <a href="{{ route('surat-masuk.index') }}" class="active">Surat Masuk</a>
        <a href="#">Disposisi</a>
        <a href="#">Surat Keluar</a>
        <a href="#">Arsip Surat</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <h1>Edit Surat Masuk</h1>
            <p>Perbarui informasi surat masuk sekolah.</p>
        </div>

        <div class="form-card">

            <form action="{{ route('surat-masuk.update', $suratMasuk->id_surat_m) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nomor Surat</label>
                    <input type="text" name="no_surat"
                           value="{{ old('no_surat', $suratMasuk->no_surat) }}"
                           required>
                    @error('no_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Terima</label>
                    <input type="date" name="tgl_terima"
                           value="{{ old('tgl_terima', $suratMasuk->tgl_terima->format('Y-m-d')) }}"
                           required>
                    @error('tgl_terima')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pengirim</label>
                    <input type="text" name="pengirim"
                           value="{{ old('pengirim', $suratMasuk->pengirim) }}"
                           required>
                    @error('pengirim')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Perihal</label>
                    <input type="text" name="perihal"
                           value="{{ old('perihal', $suratMasuk->perihal) }}"
                           required>
                    @error('perihal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>File Surat Saat Ini</label>
                    <div class="current-file">
                        <a href="{{ asset('storage/' . $suratMasuk->file_surat) }}"
                           target="_blank">
                            Lihat file surat saat ini
                        </a>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ganti File Surat (Opsional)</label>
                    <input type="file" name="file_surat"
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small>Format PDF, JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    @error('file_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan">{{ old('keterangan', $suratMasuk->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('surat-masuk.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </main>

</body>
</html>
