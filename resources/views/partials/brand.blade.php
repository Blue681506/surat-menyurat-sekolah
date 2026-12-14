{{--
    Identitas aplikasi E-SURAT.
    Dipakai di seluruh sidebar utama: logo sekolah + nama aplikasi.
    Logo memakai file asli (public/images/logo-sekolah.png) tanpa diubah bentuknya.
--}}
<style>
    .app-identity {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 34px;
    }

    .app-identity-logo {
        flex: 0 0 auto;
        width: 92px;
        height: 92px;
        max-width: 46%;
        object-fit: contain;
        object-position: center;
        display: block;
    }

    .app-identity-text {
        min-width: 0;
    }

    .app-identity-title {
        font-size: 25px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: .5px;
        color: #ffffff;
    }

    .app-identity-sub {
        margin-top: 4px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.35;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--brand-on-soft);
    }

    /* Sidebar menyempit (190-250px): kecilkan logo agar tetap sebaris dengan tulisan */
    @media (max-width: 850px) {
        .app-identity {
            gap: 8px;
            margin-bottom: 26px;
        }

        .app-identity-logo {
            width: 64px;
            height: 64px;
            max-width: 42%;
        }

        .app-identity-title {
            font-size: 16px;
            letter-spacing: .3px;
        }

        .app-identity-sub {
            font-size: 9px;
            letter-spacing: .4px;
        }
    }

    /* HP: sidebar jadi selebar layar, logo bisa tampil lebih besar lagi */
    @media (max-width: 550px) {
        .app-identity {
            gap: 12px;
            margin-bottom: 22px;
        }

        .app-identity-logo {
            width: 88px;
            height: 88px;
            max-width: none;
        }

        .app-identity-title {
            font-size: 22px;
        }

        .app-identity-sub {
            font-size: 10px;
            letter-spacing: .7px;
        }
    }
</style>

<div class="app-identity">
    <img
        src="{{ asset('images/logo-sekolah.png') }}"
        alt="Logo SMPN 2 Sedati"
        class="app-identity-logo"
        width="92"
        height="92"
        decoding="async"
    >

    <div class="app-identity-text">
        <div class="app-identity-title">E-SURAT</div>
        <div class="app-identity-sub">Sistem Surat Menyurat</div>
    </div>
</div>
