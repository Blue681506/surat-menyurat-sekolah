
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disposisi - E-Surat Sekolah</title>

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
            transition: 0.2s;
        }

        .logout button:hover {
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

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .content-header h3 {
            font-size: 18px;
            color: #1e293b;
        }

        .btn {
            display: inline-block;
            background: var(--brand);
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--brand-dark);
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid var(--brand-tint-border);
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f1f5f9;
            color: #475569;
        }

        tr:hover td {
            background: var(--brand-surface);
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status.proses {
            background: var(--brand-tint);
            color: var(--brand);
        }

        .status.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .followup-form {
            min-width: 190px;
        }

        .followup-form select,
        .followup-form textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid var(--brand-tint-border);
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 12px;
        }

        .followup-form textarea {
            resize: vertical;
            min-height: 65px;
        }

        .followup-form button {
            width: 100%;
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

            .content-header {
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
            <a href="{{ route('surat-masuk.index') }}">Surat Masuk</a>
            <a href="{{ route('disposisi.index') }}" class="active">Disposisi</a>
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

        <form action="{{ route('logout') }}" method="POST" class="logout" id="logoutForm">
            @csrf
            <button type="button" onclick="openLogoutModal()">Logout</button>
        </form>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Disposisi Surat</h1>
                <p>Pengelolaan instruksi dan tindak lanjut surat sekolah</p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->nama }}</strong>
                | {{ strtoupper(auth()->user()->role) }}
            </div>
        </div>

        <div class="welcome">
            <h2>Disposisi Surat Sekolah</h2>
            <p>
                Kelola distribusi instruksi dari Kepala Sekolah kepada Guru
                dan Staf serta pantau proses tindak lanjut surat.
            </p>
        </div>

        <section class="content-box">

            <div class="content-header">
                <h3>Daftar Disposisi</h3>

                @if (auth()->user()->role === 'kepsek')
                    <a href="{{ route('disposisi.create') }}" class="btn">
                        + Tambah Disposisi
                    </a>
                @endif
            </div>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Surat Masuk</th>
                            <th>Pengirim Disposisi</th>
                            <th>Penerima</th>
                            <th>Tanggal</th>
                            <th>Status Tindak Lanjut</th>

                            @if (auth()->user()->role === 'guru')
                                <th>Tindak Lanjut</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($disposisi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->suratMasuk->perihal ?? '-' }}</td>
                                <td>{{ $item->pengirim->nama ?? '-' }}</td>
                                <td>{{ $item->penerima->nama ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tgl_disposisi)->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="status {{ $item->status_tindak_lanjut }}">
                                        {{ ucfirst($item->status_tindak_lanjut) }}
                                    </span>
                                </td>

                                @if (auth()->user()->role === 'guru')
                                    <td>
                                        <form
                                            action="{{ route('disposisi.tindak-lanjut', $item->id_disp) }}"
                                            method="POST"
                                            class="followup-form"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <select name="status_tindak_lanjut" required>
                                                <option value="proses"
                                                    {{ $item->status_tindak_lanjut === 'proses' ? 'selected' : '' }}>
                                                    Proses
                                                </option>

                                                <option value="selesai"
                                                    {{ $item->status_tindak_lanjut === 'selesai' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>
                                            </select>

                                            <textarea
                                                name="catatan_tindak_lanjut"
                                                placeholder="Tulis catatan tindak lanjut..."
                                            >{{ $item->catatan_tindak_lanjut }}</textarea>

                                            <button type="submit" class="btn">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'guru' ? 7 : 6 }}" class="empty">
                                    Belum ada data disposisi.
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
