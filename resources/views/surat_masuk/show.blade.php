
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Surat Masuk - E-Surat Sekolah</title>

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
            margin-bottom: 25px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid var(--brand-tint-border);
            font-size: 14px;
        }

        .detail-label {
            color: #8290a3;
            font-weight: 600;
        }

        .detail-value {
            color: #263449;
        }

        .document {
            display: inline-block;
            padding: 10px 15px;
            background: var(--brand-tint);
            color: var(--brand);
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: var(--brand);
            color: white;
        }

        .btn-secondary {
            background: var(--brand-tint);
            color: #526176;
        }

        @media(max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 7px;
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
            <h1>Detail Surat Masuk</h1>
            <p>Informasi lengkap dokumen surat yang diterima sekolah.</p>
        </div>

        <section class="card">

            <h3>Informasi Surat</h3>

            <div class="detail-row">
                <div class="detail-label">Nomor Surat</div>
                <div class="detail-value">{{ $suratMasuk->no_surat }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tanggal Terima</div>
                <div class="detail-value">
                    {{ $suratMasuk->tgl_terima->format('d-m-Y') }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Pengirim</div>
                <div class="detail-value">{{ $suratMasuk->pengirim }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Perihal</div>
                <div class="detail-value">{{ $suratMasuk->perihal }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Dokumen Surat</div>
                <div class="detail-value">
                    @if($suratMasuk->file_surat)
                        <a href="{{ asset('storage/' . $suratMasuk->file_surat) }}"
                           target="_blank"
                           class="document">
                            Lihat Dokumen Surat
                        </a>
                    @else
                        Belum ada dokumen.
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Keterangan</div>
                <div class="detail-value">
                    {{ $suratMasuk->keterangan ?: '-' }}
                </div>
            </div>

            <div class="buttons">
                <a href="{{ route('surat-masuk.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ route('surat-masuk.edit', $suratMasuk->id_surat_m) }}"
                   class="btn btn-primary">
                    Edit Surat
                </a>
            </div>

        </section>

    </main>

</body>
</html>
