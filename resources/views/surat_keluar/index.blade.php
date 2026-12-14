
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keluar - E-Surat Sekolah</title>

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
            padding: 28px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .brand-desc {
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
            text-decoration: none;
            color: var(--brand-on-soft);
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--brand-light);
            color: white;
        }

        .logout {
            margin-top: 35px;
        }

        .logout button {
            width: 100%;
            border: none;
            background: #dc4545;
            color: white;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout button:hover {
            background: #c93636;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #1e293b;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        .user-info {
            background: white;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 14px;
            box-shadow: 0 2px 10px #00000008;
        }

        .welcome {
            background: var(--brand-gradient);
            padding: 30px;
            border-radius: 13px;
            color: white;
            margin-bottom: 28px;
        }

        .welcome h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 14px;
            color: var(--brand-on-soft);
            line-height: 1.6;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000008;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .section-header h3 {
            font-size: 18px;
            color: #1e293b;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .count {
            background: var(--brand-tint);
            color: var(--brand);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-add {
            display: inline-block;
            text-decoration: none;
            background: var(--brand);
            color: white;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-add:hover {
            background: var(--brand-dark);
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            padding: 14px 17px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px 17px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            text-align: left;
            padding: 14px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid var(--brand-tint-border);
            font-size: 13px;
            color: #334155;
            vertical-align: top;
        }

        tr:hover td {
            background: var(--brand-surface);
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            background: var(--brand-tint);
            color: var(--brand);
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.disetujui,
        .status.dikirim,
        .status.arsip {
            background: #dcfce7;
            color: #15803d;
        }

        .status.revisi {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status.diajukan {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-ajukan,
        .btn-setujui,
        .btn-revisi,
        .btn-edit,
        .btn-kirim,
        .btn-arsip {
            display: inline-block;
            border: none;
            color: white;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            margin-bottom: 7px;
        }

        .btn-edit {
            background: #64748b;
        }

        .btn-edit:hover {
            background: #475569;
        }

        .btn-ajukan {
            background: var(--brand);
        }

        .btn-ajukan:hover {
            background: var(--brand-dark);
        }

        .btn-setujui {
            background: #16a34a;
        }

        .btn-setujui:hover {
            background: #15803d;
        }

        .btn-revisi {
            background: #dc4545;
            margin-top: 7px;
        }

        .btn-revisi:hover {
            background: #c93636;
        }

        .btn-kirim {
            background: #0d9488;
        }

        .btn-kirim:hover {
            background: #0f766e;
        }

        .btn-arsip {
            background: #7c3aed;
        }

        .btn-arsip:hover {
            background: #6d28d9;
        }

        .form-revisi {
            width: 190px;
            margin-top: 8px;
        }

        .form-revisi textarea {
            width: 100%;
            min-height: 65px;
            resize: vertical;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 8px;
            font-size: 12px;
            outline: none;
        }

        .form-revisi textarea:focus {
            border-color: var(--brand);
        }

        .waiting {
            color: #92400e;
            font-size: 12px;
            font-weight: bold;
        }

        .catatan {
            display: block;
            margin-top: 7px;
            color: #b91c1c;
            font-size: 12px;
            line-height: 1.5;
            max-width: 220px;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            padding: 20px;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 380px;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            transform: scale(0.8) translateY(20px);
            transition: transform 0.25s ease;
        }

        .modal-overlay.show .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-icon {
            width: 65px;
            height: 65px;
            background: #fee2e2;
            color: #dc4545;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 18px;
            font-size: 30px;
            font-weight: bold;
        }

        .modal-box h3 {
            font-size: 21px;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .modal-box p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
        }

        .modal-actions button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cancel {
            background: var(--brand-tint);
            color: #334155;
        }

        .btn-cancel:hover {
            background: var(--brand-tint-strong);
        }

        .btn-confirm {
            background: #dc4545;
            color: white;
        }

        .btn-confirm:hover {
            background: #c53030;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .content-box {
                padding: 18px;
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

        <form action="{{ route('logout') }}" method="POST" class="logout" id="logoutForm">
            @csrf
            <button type="button" onclick="openLogoutModal()">Logout</button>
        </form>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Surat Keluar</h1>
                <p>Pengelolaan dan pemantauan surat keluar sekolah</p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->nama }}</strong>
                | {{ strtoupper(auth()->user()->role) }}
            </div>
        </div>

        <div class="welcome">
            <h2>Surat Keluar Sekolah</h2>
            <p>
                Pantau pengajuan, persetujuan, pengiriman, dan pengarsipan
                surat keluar melalui sistem informasi E-Surat Sekolah.
            </p>
        </div>

        <section class="content-box">

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="section-header">
                <h3>Daftar Surat Keluar</h3>

                <div class="header-actions">
                    <span class="count">{{ $suratKeluar->count() }} Surat</span>

                    @if(in_array(auth()->user()->role, ['tu', 'admin']))
                        <a href="{{ route('surat-keluar.create') }}" class="btn-add">
                            + Tambah Surat
                        </a>
                    @endif
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Tujuan</th>
                            <th>Perihal</th>
                            <th>Tanggal Surat</th>
                            <th>Status</th>
                            <th>Catatan Revisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suratKeluar as $surat)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $surat->no_surat ?? '-' }}</td>

                                <td>{{ $surat->tujuan }}</td>

                                <td>{{ $surat->perihal }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($surat->tgl_surat)->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="status {{ $surat->status }}">
                                        {{ ucfirst($surat->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($surat->catatan_revisi)
                                        <span class="catatan">
                                            {{ $surat->catatan_revisi }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{-- AKSI TU DAN ADMIN --}}
                                    @if(in_array(auth()->user()->role, ['tu', 'admin']))

                                        @if(in_array($surat->status, ['draft', 'revisi']))

                                            <a
                                                href="{{ route('surat-keluar.edit', $surat->id_surat_k) }}"
                                                class="btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('surat-keluar.ajukan', $surat->id_surat_k) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengajukan surat ini kepada Kepala Sekolah?')"
                                            >
                                                @csrf

                                                <button type="submit" class="btn-ajukan">
                                                    Ajukan
                                                </button>
                                            </form>

                                        @elseif($surat->status === 'disetujui')

                                            <form
                                                action="{{ route('surat-keluar.kirim', $surat->id_surat_k) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin surat ini sudah dikirim kepada tujuan?')"
                                            >
                                                @csrf

                                                <button type="submit" class="btn-kirim">
                                                    Tandai Dikirim
                                                </button>
                                            </form>

                                        @elseif($surat->status === 'dikirim')

                                            <form
                                                action="{{ route('surat-keluar.arsipkan', $surat->id_surat_k) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengarsipkan surat ini?')"
                                            >
                                                @csrf

                                                <button type="submit" class="btn-arsip">
                                                    Arsipkan
                                                </button>
                                            </form>

                                        @else
                                            <span>-</span>
                                        @endif

                                    {{-- AKSI KEPALA SEKOLAH --}}
                                    @elseif(
                                        auth()->user()->role === 'kepsek'
                                        && $surat->status === 'diajukan'
                                    )

                                        <form
                                            action="{{ route('surat-keluar.setujui', $surat->id_surat_k) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menyetujui surat ini?')"
                                        >
                                            @csrf

                                            <button type="submit" class="btn-setujui">
                                                Setujui
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('surat-keluar.revisi', $surat->id_surat_k) }}"
                                            method="POST"
                                            class="form-revisi"
                                            onsubmit="return confirm('Yakin ingin meminta revisi surat ini?')"
                                        >
                                            @csrf

                                            <textarea
                                                name="catatan_revisi"
                                                placeholder="Tuliskan alasan revisi..."
                                                required
                                                maxlength="1000"
                                            ></textarea>

                                            <button type="submit" class="btn-revisi">
                                                Minta Revisi
                                            </button>
                                        </form>

                                    @elseif($surat->status === 'diajukan')
                                        <span class="waiting">
                                            Menunggu Kepsek
                                        </span>

                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data surat keluar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <!-- POPUP LOGOUT -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <div class="modal-icon">!</div>
            <h3>Yakin ingin logout?</h3>
            <p>Apakah Anda yakin ingin keluar dari akun E-Surat Sekolah?</p>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeLogoutModal()">
                    Tidak
                </button>

                <button type="button" class="btn-confirm" onclick="confirmLogout()">
                    Ya, Logout
                </button>
            </div>
        </div>
    </div>

    <script>
        const logoutModal = document.getElementById('logoutModal');

        function openLogoutModal() {
            logoutModal.classList.add('show');
        }

        function closeLogoutModal() {
            logoutModal.classList.remove('show');
        }

        function confirmLogout() {
            if (confirm('Apakah kamu yakin ingin logout?')) { document.getElementById('logoutForm').submit(); }
        }

        logoutModal.addEventListener('click', function(event) {
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

</body>
</html>
