```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-SURAT | SMP Negeri 2 Sedati</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #26334a;
            background: #ffffff;
        }

        :root {
            --navy: #173b70;
            --blue: #312e8d;
            --light: #f4f6fc;
            --text: #65718a;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            padding: 18px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 18px rgba(0,0,0,0.05);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #173b70, #312e8d);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 17px;
        }

        .brand-name h2 {
            font-size: 19px;
            color: var(--navy);
            font-weight: 800;
        }

        .brand-name p {
            font-size: 10px;
            color: var(--text);
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            text-decoration: none;
            color: #526078;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .login-btn {
            background: var(--navy);
            color: white !important;
            padding: 12px 23px;
            border-radius: 9px;
        }

        .login-btn:hover {
            background: var(--blue);
        }

        /* HERO */
        .hero {
            min-height: 590px;
            padding: 90px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            background:
                radial-gradient(circle at 85% 30%, rgba(93,105,190,.16), transparent 30%),
                linear-gradient(120deg, #f5f7ff, #ffffff);
            overflow: hidden;
        }

        .hero-content {
            max-width: 590px;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 16px;
            background: #e8ebff;
            color: var(--blue);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 56px);
            line-height: 1.17;
            color: #172f55;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .hero h1 span {
            color: var(--blue);
        }

        .hero p {
            font-size: 15px;
            line-height: 1.9;
            color: var(--text);
            max-width: 510px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(135deg, #173b70, #312e8d);
            color: white;
            padding: 15px 25px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(49,46,141,.2);
            transition: .3s;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(49,46,141,.28);
        }

        .btn-secondary {
            display: inline-block;
            text-decoration: none;
            border: 1px solid #d8deeb;
            color: var(--navy);
            padding: 15px 25px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .hero-visual {
            width: 430px;
            min-width: 300px;
            height: 350px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-card {
            width: 330px;
            padding: 35px;
            border-radius: 25px;
            background: white;
            box-shadow: 0 25px 70px rgba(23,59,112,.14);
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .visual-icon {
            width: 95px;
            height: 95px;
            margin: 0 auto 23px;
            border-radius: 25px;
            background: linear-gradient(135deg, #173b70, #4945b6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 43px;
        }

        .visual-card h3 {
            font-size: 19px;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .visual-card p {
            font-size: 12px;
            margin: auto;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #dfe4ff;
        }

        .circle-one {
            width: 170px;
            height: 170px;
            top: 0;
            right: 0;
        }

        .circle-two {
            width: 100px;
            height: 100px;
            bottom: 0;
            left: 0;
            background: #e6edfa;
        }

        /* GENERAL SECTION */
        section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .section-heading span {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: 32px;
            color: #172f55;
            margin: 14px 0;
        }

        .section-heading p {
            color: var(--text);
            font-size: 14px;
            line-height: 1.8;
        }

        /* ABOUT */
        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 65px;
            background: white;
        }

        .about-box {
            background: linear-gradient(145deg, #173b70, #312e8d);
            padding: 45px;
            border-radius: 22px;
            color: white;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .about-box .big-icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .about-box h3 {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .about-box p {
            font-size: 13px;
            line-height: 1.8;
            color: #e1e6ff;
        }

        .about-content span {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .about-content h2 {
            font-size: 31px;
            color: #172f55;
            margin: 15px 0 20px;
        }

        .about-content p {
            font-size: 14px;
            line-height: 1.9;
            color: var(--text);
        }

        /* FEATURES */
        .features {
            background: var(--light);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            padding: 30px 23px;
            border-radius: 16px;
            border: 1px solid #edf0f7;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(23,59,112,.09);
        }

        .feature-icon {
            width: 53px;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #edf0ff;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 16px;
            color: var(--navy);
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 12px;
            line-height: 1.8;
            color: var(--text);
        }

        /* BENEFITS */
        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .benefit-item {
            padding: 25px;
            border-left: 3px solid var(--blue);
            background: #fafbff;
            border-radius: 0 12px 12px 0;
        }

        .benefit-item h3 {
            font-size: 16px;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .benefit-item p {
            font-size: 12px;
            color: var(--text);
            line-height: 1.8;
        }

        /* CTA */
        .cta {
            padding: 65px 8%;
            background: linear-gradient(120deg, #173b70, #312e8d);
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #e1e6ff;
            font-size: 14px;
            margin-bottom: 27px;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: var(--navy);
            text-decoration: none;
            padding: 14px 26px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
        }

        /* FOOTER */
        footer {
            padding: 30px 8%;
            background: #10294d;
            color: #dce5f7;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        footer h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        footer p {
            font-size: 11px;
            color: #b7c5df;
        }

        footer .copyright {
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-content {
                margin: auto;
            }

            .hero p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 15px 5%;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 10px;
            }

            .nav-links a:not(.login-btn) {
                display: none;
            }

            .hero {
                padding: 75px 6%;
            }

            .hero-visual {
                width: 100%;
                min-width: unset;
            }

            section {
                padding: 65px 6%;
            }

            .feature-grid,
            .benefit-grid {
                grid-template-columns: 1fr;
            }

            .section-heading h2,
            .about-content h2 {
                font-size: 26px;
            }

            footer {
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="brand">
            <div class="brand-logo">ES</div>
            <div class="brand-name">
                <h2>E-SURAT</h2>
                <p>SMP NEGERI 2 SEDATI</p>
            </div>
        </div>

        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="#keunggulan">Keunggulan</a>
            <a href="{{ route('login') }}" class="login-btn">Masuk Sistem</a>
        </div>
    </nav>


    <!-- HERO -->
    <div class="hero" id="beranda">
        <div class="hero-content">
            <div class="hero-label">SISTEM INFORMASI SEKOLAH DIGITAL</div>

            <h1>
                Pengelolaan Surat Sekolah Menjadi Lebih
                <span>Praktis & Terorganisir.</span>
            </h1>

            <p>
                Selamat datang di E-SURAT SMP Negeri 2 Sedati.
                Sistem informasi pengelolaan surat menyurat berbasis digital
                untuk membantu administrasi sekolah menjadi lebih mudah,
                efektif, dan terstruktur.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-primary">
                    Masuk ke Sistem →
                </a>

                <a href="#tentang" class="btn-secondary">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="circle circle-one"></div>
            <div class="circle circle-two"></div>

            <div class="visual-card">
                <div class="visual-icon">✉</div>
                <h3>E-SURAT SEKOLAH</h3>
                <p>
                    Pengelolaan surat masuk, disposisi,
                    surat keluar, dan arsip secara digital.
                </p>
            </div>
        </div>
    </div>


    <!-- TENTANG -->
    <section class="about" id="tentang">
        <div class="about-box">
            <div class="big-icon">🏫</div>
            <h3>SMP Negeri 2 Sedati</h3>
            <p>
                Sistem informasi administrasi surat menyurat
                yang dirancang untuk mendukung pengelolaan
                dokumen sekolah secara digital.
            </p>
        </div>

        <div class="about-content">
            <span>TENTANG E-SURAT</span>
            <h2>Administrasi Sekolah dalam Satu Sistem</h2>

            <p>
                E-SURAT merupakan aplikasi pengelolaan surat menyurat
                sekolah berbasis digital yang membantu proses pencatatan,
                pengelolaan, disposisi, hingga pengarsipan surat.
                <br><br>
                Dengan sistem ini, proses administrasi surat dapat
                dilakukan secara lebih terstruktur sehingga dokumen
                sekolah lebih mudah ditemukan dan dikelola.
            </p>
        </div>
    </section>


    <!-- FITUR -->
    <section class="features" id="fitur">
        <div class="section-heading">
            <span>FITUR SISTEM</span>
            <h2>Layanan Utama E-SURAT</h2>
            <p>
                Berbagai fitur untuk mendukung kegiatan administrasi
                surat menyurat di SMP Negeri 2 Sedati.
            </p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">📩</div>
                <h3>Surat Masuk</h3>
                <p>
                    Mencatat dan mengelola surat yang diterima
                    sekolah secara digital dan terorganisir.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Disposisi</h3>
                <p>
                    Memudahkan penyampaian arahan dan tindak lanjut
                    surat kepada pihak yang berkepentingan.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📤</div>
                <h3>Surat Keluar</h3>
                <p>
                    Membantu proses pembuatan, pengajuan,
                    persetujuan, dan pengiriman surat keluar.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🗂️</div>
                <h3>Arsip Surat</h3>
                <p>
                    Menyimpan dokumen surat agar lebih rapi
                    dan mudah ditemukan kembali.
                </p>
            </div>

        </div>
    </section>


    <!-- KEUNGGULAN -->
    <section id="keunggulan">
        <div class="section-heading">
            <span>KEUNGGULAN SISTEM</span>
            <h2>Mengapa Menggunakan E-SURAT?</h2>
            <p>
                Mendukung pengelolaan administrasi sekolah
                yang lebih efektif dan efisien.
            </p>
        </div>

        <div class="benefit-grid">

            <div class="benefit-item">
                <h3>⚡ Proses Lebih Efisien</h3>
                <p>
                    Membantu mempercepat pencatatan dan pengelolaan
                    surat tanpa harus bergantung sepenuhnya pada
                    pencatatan manual.
                </p>
            </div>

            <div class="benefit-item">
                <h3>🔎 Mudah Dicari</h3>
                <p>
                    Data surat tersimpan secara terstruktur
                    sehingga memudahkan pencarian dokumen.
                </p>
            </div>

            <div class="benefit-item">
                <h3>🔐 Pengelolaan Teratur</h3>
                <p>
                    Akses sistem disesuaikan dengan peran
                    pengguna dalam kegiatan administrasi sekolah.
                </p>
            </div>

        </div>
    </section>


    <!-- CALL TO ACTION -->
    <div class="cta">
        <h2>Mulai Gunakan E-SURAT</h2>
        <p>
            Kelola administrasi surat menyurat sekolah
            dengan lebih mudah dan terorganisir.
        </p>

        <a href="{{ route('login') }}">
            Masuk ke Sistem →
        </a>
    </div>


    <!-- FOOTER -->
    <footer>
        <div>
            <h3>E-SURAT | SMP Negeri 2 Sedati</h3>
            <p>Sistem Informasi Pengelolaan Surat Menyurat Sekolah</p>
        </div>

        <div class="copyright">
            © {{ date('Y') }} E-SURAT SMP Negeri 2 Sedati.
            Seluruh Hak Cipta Dilindungi.
        </div>
    </footer>

</body>
</html>
```