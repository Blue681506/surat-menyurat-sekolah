
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - E-Surat</title>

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
            color: #263445;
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
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--brand-on-soft);
            margin-bottom: 35px;
        }

        .menu-title {
            font-size: 11px;
            color: var(--brand-on-muted);
            margin: 22px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: var(--brand-on-soft);
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 6px;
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
            margin-bottom: 25px;
        }

        .topbar h2 {
            color: var(--brand);
            font-size: 22px;
        }

        .user-info {
            font-size: 13px;
            color: #64748b;
        }

        .welcome {
            background: var(--brand-gradient);
            color: white;
            padding: 25px 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 8px;
            font-size: 22px;
        }

        .welcome p {
            font-size: 13px;
            color: var(--brand-on-soft);
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .table-header h3 {
            color: var(--brand);
            font-size: 17px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-add {
            background: var(--brand);
            color: white;
        }

        .btn-add:hover {
            background: var(--brand-dark);
        }

        .btn-edit {
            background: var(--brand-tint);
            color: var(--brand);
        }

        .btn-edit:hover {
            background: var(--brand-tint-strong);
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: var(--brand-tint);
        }

        th {
            color: var(--brand);
            font-size: 12px;
            text-align: left;
            padding: 14px 12px;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--brand-tint-border);
            font-size: 13px;
            color: #475569;
        }

        tbody tr:hover {
            background: var(--brand-surface);
        }

        .role {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: var(--brand-tint);
            color: var(--brand);
            font-size: 11px;
            font-weight: bold;
        }

        .status-aktif {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: bold;
        }

        .status-nonaktif {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 11px;
            font-weight: bold;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            color: #8492a6;
            padding: 30px;
        }

        /* TOMBOL LOGOUT */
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
        }

        .logout:hover {
            background: #c93636;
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

        @media (max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                gap: 12px;
                flex-wrap: wrap;
            }

            .table-header {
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
        <a href="{{ route('disposisi.index') }}">Disposisi</a>
        <a href="{{ route('surat-keluar.index') }}">Surat Keluar</a>
        <a href="{{ route('arsip.index') }}">Arsip Surat</a>
    </nav>

    <div class="menu-title">Pengaturan</div>

    <nav class="menu">
        <a href="{{ route('manajemen-pengguna.index') }}" class="active">
            Manajemen Pengguna
        </a>
    </nav>

    <form id="logoutForm" action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="button" class="logout" onclick="openLogoutModal()">
            Logout
        </button>
    </form>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Manajemen Pengguna</h2>

        <div class="user-info">
            {{ auth()->user()->nama }} |
            {{ strtoupper(auth()->user()->role) }}
        </div>
    </div>

    <section class="welcome">
        <h2>Data Pengguna</h2>
        <p>Kelola akun Admin, Tata Usaha, Kepala Sekolah, dan Guru.</p>
    </section>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="table-card">

        <div class="table-header">
            <h3>Daftar Pengguna Sistem</h3>

            <a href="{{ route('manajemen-pengguna.create') }}" class="btn btn-add">
                + Tambah Pengguna
            </a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengguna as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $user->nama }}</td>

                            <td>{{ $user->username }}</td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="role">
                                    @switch($user->role)
                                        @case('admin')
                                            ADMIN
                                            @break
                                        @case('tu')
                                            TU
                                            @break
                                        @case('kepsek')
                                            KEPSEK
                                            @break
                                        @case('guru')
                                            GURU
                                            @break
                                    @endswitch
                                </span>
                            </td>

                            <td>
                                @if ($user->status === 'aktif')
                                    <span class="status-aktif">Aktif</span>
                                @else
                                    <span class="status-nonaktif">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="action">
                                    <a
                                        href="{{ route('manajemen-pengguna.edit', $user->id_user) }}"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    @if ($user->id_user != auth()->id())
                                        <form
                                            action="{{ route('manajemen-pengguna.destroy', $user->id_user) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengguna ini?');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data pengguna.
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
            <button
                type="button"
                class="btn-cancel"
                onclick="closeLogoutModal()"
            >
                Tidak
            </button>

            <button
                type="button"
                class="btn-confirm"
                onclick="confirmLogout()"
            >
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
        document.getElementById('logoutForm').submit();
    }

    // Tutup popup jika area luar diklik
    logoutModal.addEventListener('click', function(event) {
        if (event.target === logoutModal) {
            closeLogoutModal();
        }
    });

    // Tutup popup dengan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLogoutModal();
        }
    });
</script>

</body>
</html>
