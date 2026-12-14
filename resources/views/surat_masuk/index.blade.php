
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk - E-Surat Sekolah</title>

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

        .menu a.active,
        .menu a:hover {
            background: var(--brand-light);
            color: white;
        }

        .logout {
            width: 100%;
            border: none;
            background: #dc4545;
            color: white;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 35px;
            font-size: 14px;
            transition: 0.2s;
        }

        .logout:hover {
            background: #c53030;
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

        .topbar h2 {
            font-size: 23px;
        }

        .user {
            background: white;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 14px;
            box-shadow: 0 2px 10px #00000008;
        }

        .welcome {
            background: var(--brand-gradient);
            padding: 30px;
            color: white;
            border-radius: 13px;
            margin-bottom: 28px;
        }

        .welcome h2 {
            margin-bottom: 10px;
            font-size: 24px;
        }

        .welcome p {
            color: var(--brand-on-soft);
            font-size: 14px;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000008;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .card-header h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .card-header p {
            color: #64748b;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            background: var(--brand);
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--brand-dark);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .action a {
            color: var(--brand);
            text-decoration: none;
            margin-right: 9px;
            font-weight: 500;
        }

        .action a:hover {
            text-decoration: underline;
        }

        .action button {
            background: none;
            border: none;
            color: #dc4545;
            cursor: pointer;
            font-size: 13px;
        }

        .success {
            padding: 13px 16px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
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

            .card-header {
                align-items: flex-start;
                flex-direction: column;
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
            <a href="{{ route('surat-masuk.index') }}" class="active">Surat Masuk</a>
            <a href="{{ route('disposisi.index') }}">Disposisi</a>
            <a href="{{ route('surat-keluar.index') }}">Surat Keluar</a>
            <a href="{{ route('arsip.index') }}">Arsip Surat</a>
        </nav>

        @if (auth()->user()->role === 'admin')
            <div class="menu-title">Pengaturan</div>

            <nav class="menu">
                <a href="{{ route('manajemen-pengguna.index') }}">
                    Manajemen Pengguna
                </a>
            </nav>
        @endif

        <form action="{{ route('logout') }}" method="POST" id="logoutForm">
            @csrf
            <button type="button" class="logout" onclick="openLogoutModal()">
                Logout
            </button>
        </form>
    </aside>

    <main class="main">

        <div class="topbar">
            <h2>Surat Masuk</h2>

            <div class="user">
                {{ auth()->user()->nama }} |
                {{ strtoupper(auth()->user()->role) }}
            </div>
        </div>

        <section class="welcome">
            <h2>Data Surat Masuk</h2>
            <p>
                Kelola dan arsipkan seluruh surat yang diterima sekolah.
            </p>
        </section>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <section class="content-box">

            <div class="card-header">
                <div>
                    <h3>Daftar Surat Masuk</h3>
                    <p>
                        Total {{ $suratMasuk->count() }} surat tercatat
                    </p>
                </div>

                @if (in_array(auth()->user()->role, ['admin', 'tu']))
                    <a href="{{ route('surat-masuk.create') }}" class="btn">
                        + Tambah Surat
                    </a>
                @endif
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal Terima</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suratMasuk as $index => $surat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $surat->no_surat }}</td>
                                <td>{{ $surat->tgl_terima->format('d-m-Y') }}</td>
                                <td>{{ $surat->pengirim }}</td>
                                <td>{{ $surat->perihal }}</td>

                                <td class="action">
                                    <a href="{{ route('surat-masuk.show', $surat->id_surat_m) }}">
                                        Detail
                                    </a>

                                    @if (in_array(auth()->user()->role, ['admin', 'tu']))
                                        <a href="{{ route('surat-masuk.edit', $surat->id_surat_m) }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('surat-masuk.destroy', $surat->id_surat_m) }}"
                                              method="POST"
                                              style="display:inline"
                                              onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data surat masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <!-- POPUP KONFIRMASI LOGOUT -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <div class="modal-icon">!</div>

            <h3>Yakin ingin logout?</h3>

            <p>
                Apakah Anda yakin ingin keluar dari akun E-Surat Sekolah?
            </p>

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
