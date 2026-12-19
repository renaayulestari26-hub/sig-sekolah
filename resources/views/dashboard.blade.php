<x-app-layout>

    <style>
        .operator-dashboard {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px;
        }

        /* HEADER UTAMA */
        .operator-hero {
            background: linear-gradient(120deg, #123D35, #166534, #15803d);
            padding: 35px;
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(21, 128, 61, 0.16);
        }

        .operator-hero::after {
            content: "🏫";
            position: absolute;
            right: 45px;
            top: 45px;
            font-size: 105px;
            opacity: 0.12;
        }

        .hero-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .hero-logo {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.16);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .hero-brand h2 {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.8px;
        }

        .hero-brand p {
            color: #d1fae5;
            font-size: 12px;
            margin-top: 3px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #bbf7d0;
            margin-bottom: 12px;
        }

        .operator-hero h1 {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .operator-hero .hero-description {
            color: #dcfce7;
            font-size: 14px;
            line-height: 1.8;
            max-width: 650px;
        }

        .hero-footer {
            margin-top: 22px;
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        /* JUDUL */
        .section-title {
            margin: 35px 0 18px;
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
        }

        .section-description {
            font-size: 13px;
            color: #64748b;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        /* MENU */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .menu-card {
            display: block;
            padding: 27px;
            background: white;
            border-radius: 17px;
            border: 1px solid #e2e8f0;
            text-decoration: none !important;
            color: #1e293b !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: all 0.25s ease;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.09);
            border-color: #86efac;
        }

        .menu-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 29px;
            margin-bottom: 20px;
        }

        .icon-map {
            background: #dcfce7;
        }

        .icon-school {
            background: #dbeafe;
        }

        .menu-card h3 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .menu-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .menu-action {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 18px;
            border-radius: 9px;
            color: white;
            font-size: 13px;
            font-weight: 700;
        }

        .action-map {
            background: #15803d;
        }

        .action-school {
            background: #2563eb;
        }

        /* INFORMASI AKUN */
        .account-card {
            margin-top: 28px;
            padding: 27px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }

        .account-card h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 22px;
            color: #1e293b;
        }

        .account-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .account-item small {
            display: block;
            color: #64748b;
            margin-bottom: 7px;
            font-size: 12px;
        }

        .account-item strong {
            color: #334155;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .dashboard-footer {
            text-align: center;
            padding: 25px 10px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .operator-dashboard {
                padding: 22px 15px;
            }

            .operator-hero {
                padding: 25px;
            }

            .operator-hero h1 {
                font-size: 23px;
            }

            .operator-hero::after {
                right: 12px;
                top: 75px;
                font-size: 65px;
            }

            .menu-grid,
            .account-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div style="background:#f1f5f9; min-height:100vh;">

        <main class="operator-dashboard">

            <!-- HEADER DASHBOARD -->
            <section class="operator-hero">

                <div class="hero-brand">
                    <div class="hero-logo">🎓</div>

                    <div>
                        <h2>SIG PENDATAAN SEKOLAH</h2>
                        <p>Sistem Informasi Geografis Pendataan Sekolah</p>
                    </div>
                </div>

                <div class="hero-content">

                    <div class="hero-label">
                        DASHBOARD OPERATOR SEKOLAH
                    </div>

                    <h1>
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>

                    <p class="hero-description">
                        Selamat datang di Sistem Informasi Geografis
                        Pendataan Sekolah. Kelola informasi sekolah,
                        perbarui profil, dan pantau persebaran lokasi
                        sekolah melalui satu halaman.
                    </p>

                    <div class="hero-footer">
                        <span class="hero-badge">
                            ✓ {{ Auth::user()->roleLabel() }}
                        </span>
                    </div>

                </div>

            </section>

            <!-- MENU UTAMA -->
            <h2 class="section-title">Menu Utama</h2>

            <p class="section-description">
                Pilih menu berikut untuk mengakses fitur sistem.
            </p>

            <section class="menu-grid">

                <!-- PETA SEKOLAH -->
                <a href="{{ route('peta.index') }}"
                   class="menu-card">

                    <div class="menu-icon icon-map">
                        🗺️
                    </div>

                    <h3>Peta Sekolah</h3>

                    <p>
                        Lihat persebaran lokasi sekolah pada peta digital.
                        Klik marker untuk mengetahui informasi dan profil
                        setiap sekolah.
                    </p>

                    <span class="menu-action action-map">
                        Buka Peta Sekolah →
                    </span>

                </a>

                <!-- SEKOLAH SAYA -->
                <a href="{{ route('operator.sekolah.index') }}"
                   class="menu-card">

                    <div class="menu-icon icon-school">
                        🏫
                    </div>

                    <h3>Sekolah Saya</h3>

                    <p>
                        Kelola informasi dasar sekolah serta perbarui
                        profil sekolah yang terhubung dengan akun Anda.
                    </p>

                    <span class="menu-action action-school">
                        Kelola Sekolah Saya →
                    </span>

                </a>

            </section>

            <!-- INFORMASI AKUN -->
            <section class="account-card">

                <h3>👤 Informasi Akun</h3>

                <div class="account-grid">

                    <div class="account-item">
                        <small>Nama Pengguna</small>
                        <strong>{{ Auth::user()->name }}</strong>
                    </div>

                    <div class="account-item">
                        <small>Alamat Email</small>
                        <strong>{{ Auth::user()->email }}</strong>
                    </div>

                    <div class="account-item">
                        <small>Hak Akses</small>
                        <strong>{{ Auth::user()->roleLabel() }}</strong>
                    </div>

                    <div class="account-item">
                        <small>Sekolah Terhubung</small>
                        <strong>
                            {{ Auth::user()->sekolah?->nama ?? 'Belum terhubung dengan sekolah' }}
                        </strong>
                    </div>

                </div>

            </section>

            <footer class="dashboard-footer">
                SIG Pendataan Sekolah &copy; {{ date('Y') }}
                <br>
                Sistem Informasi Geografis Pendataan Sekolah
            </footer>

        </main>

    </div>

</x-app-layout>
