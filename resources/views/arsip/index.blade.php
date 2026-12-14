
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Surat - E-Surat Sekolah</title>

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
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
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

        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px #00000008;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 18px;
            color: #1e293b;
        }

        .count {
            background: var(--brand-tint);
            color: var(--brand);
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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
        }

        tr:hover td {
            background: var(--brand-surface);
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            padding: 15px;
        }

        /* POPUP KONFIRMASI LOGOUT */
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
                gap: 15px;
                flex-direction: column;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .section {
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
            <a href="{{ route('surat-keluar.index') }}">Surat Keluar</a>
            <a href="{{ route('arsip.index') }}" class="active">Arsip Surat</a>
        </nav>

        @if (auth()->user()->role === 'admin')
            <div class="menu-title">Pengaturan</div>

            <nav class="menu">
                <a href="{{ route('manajemen-pengguna.index') }}">
                    Manajemen Pengguna
                </a>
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
                <h1>Arsip Surat</h1>
                <p>Dokumentasi dan penyimpanan surat sekolah</p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->nama }}</strong>
                | {{ strtoupper(auth()->user()->role) }}
            </div>
        </div>

        <div class="welcome">
            <h2>Arsip Surat Sekolah</h2>
            <p>
                Kelola dan lihat dokumentasi surat masuk serta surat keluar
                yang telah tersimpan dalam sistem E-Surat Sekolah.
            </p>
        </div>

        <!-- Arsip Surat Masuk -->
        <section class="section">
            <div class="section-header">
                <h2>Arsip Surat Masuk</h2>
                <span class="count">{{ $suratMasuk->count() }} Surat</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal Terima</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($suratMasuk as $index => $surat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $surat->no_surat }}</td>
                                <td>
                                    {{ $surat->tgl_terima
                                        ? \Carbon\Carbon::parse($surat->tgl_terima)->format('d-m-Y')
                                        : '-' }}
                                </td>
                                <td>{{ $surat->pengirim }}</td>
                                <td>{{ $surat->perihal }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada surat masuk yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Arsip Surat Keluar -->
        <section class="section">
            <div class="section-header">
                <h2>Arsip Surat Keluar</h2>
                <span class="count">{{ $suratKeluar->count() }} Surat</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal Surat</th>
                            <th>Tujuan</th>
                            <th>Perihal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($suratKeluar as $index => $surat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $surat->no_surat ?? '-' }}</td>
                                <td>
                                    {{ $surat->tgl_surat
                                        ? \Carbon\Carbon::parse($surat->tgl_surat)->format('d-m-Y')
                                        : '-' }}
                                </td>
                                <td>{{ $surat->tujuan }}</td>
                                <td>{{ $surat->perihal }}</td>
                                <td>
                                    <span class="status">Arsip</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada surat keluar yang berstatus arsip.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="footer">
            E-Surat Sekolah &copy; {{ date('Y') }} - Sistem Informasi Persuratan Digital
        </div>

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
