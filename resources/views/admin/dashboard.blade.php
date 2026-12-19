<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - SIG Sekolah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: linear-gradient(120deg, #172554, #1e40af, #2563eb);
            color: white;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.18);
        }

        .brand h2 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .brand p {
            color: #dbeafe;
            font-size: 13px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-detail {
            text-align: right;
        }

        .admin-detail strong {
            display: block;
            margin-bottom: 5px;
        }

        .admin-detail span {
            font-size: 12px;
            color: #dbeafe;
        }

        .logout button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .logout button:hover {
            background: #dc2626;
        }

        main {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px;
        }

        .welcome {
            background: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }

        .welcome h1 {
            font-size: 25px;
            color: #172554;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0,0,0,0.08);
        }

        .card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: #2563eb;
        }

        .card h3 {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .card p {
            font-size: 30px;
            font-weight: 800;
            color: #1e40af;
        }

        .card-icon {
            font-size: 24px;
            margin-bottom: 13px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .menu-card {
            display: block;
            background: white;
            padding: 28px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #1e293b;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: 0.25s ease;
            cursor: pointer;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.10);
            border-color: #93c5fd;
        }

        .menu-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 29px;
            margin-bottom: 18px;
        }

        .icon-map {
            background: #dcfce7;
        }

        .icon-user {
            background: #dbeafe;
        }

        .menu-card h3 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .menu-card p {
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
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
            font-weight: bold;
        }

        .action-map {
            background: #15803d;
        }

        .action-user {
            background: #2563eb;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            header {
                padding: 20px;
            }

            .admin-profile {
                width: 100%;
                justify-content: space-between;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            main {
                padding: 25px 16px;
            }

            .welcome h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="brand">
            <h2>🏫 SIG SEKOLAH</h2>
            <p>Sistem Informasi Geografis Pendataan Sekolah</p>
        </div>

        <div class="admin-profile">

            <div class="admin-detail">
                <strong>{{ Auth::user()->name }}</strong>
                <span>Administrator Sistem</span>
            </div>

            <form class="logout"
                  action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                    onclick="return confirm('Apakah kamu yakin ingin logout?')">
                    Logout
                </button>
            </form>

        </div>
    </header>

    <main>

        <!-- Sambutan -->
        <section class="welcome">
            <h1>Selamat Datang, Administrator!</h1>

            <p>
                Selamat datang di halaman pengelolaan Sistem Informasi
                Geografis Pendataan Sekolah. Melalui dashboard ini,
                Anda dapat memantau statistik sekolah, melihat persebaran
                lokasi sekolah, dan mengelola akun pengguna sistem.
            </p>
        </section>

        <!-- Statistik -->
        <h2 class="section-title">
            📊 Ringkasan Data Sekolah
        </h2>

        <section class="cards">

            <div class="card">
                <div class="card-icon">🏫</div>
                <h3>Total Sekolah</h3>
                <p>{{ $totalSekolah }}</p>
            </div>

            <div class="card">
                <div class="card-icon">🏛️</div>
                <h3>Sekolah Negeri</h3>
                <p>{{ $totalNegeri }}</p>
            </div>

            <div class="card">
                <div class="card-icon">🏢</div>
                <h3>Sekolah Swasta</h3>
                <p>{{ $totalSwasta }}</p>
            </div>

            <div class="card">
                <div class="card-icon">📚</div>
                <h3>Jenjang SD</h3>
                <p>{{ $totalSD }}</p>
            </div>

            <div class="card">
                <div class="card-icon">📖</div>
                <h3>Jenjang SMP</h3>
                <p>{{ $totalSMP }}</p>
            </div>

            <div class="card">
                <div class="card-icon">🎓</div>
                <h3>Jenjang SMA</h3>
                <p>{{ $totalSMA }}</p>
            </div>

            <div class="card">
                <div class="card-icon">💻</div>
                <h3>Jenjang SMK</h3>
                <p>{{ $totalSMK }}</p>
            </div>

        </section>

        <!-- Menu Utama -->
        <h2 class="section-title">
            Menu Administrator
        </h2>

        <section class="menu-grid">

            <!-- Menu Peta -->
            <a href="{{ route('peta.index') }}"
               class="menu-card">

                <div class="menu-icon icon-map">
                    🗺️
                </div>

                <h3>Peta Sekolah</h3>

                <p>
                    Lihat persebaran lokasi sekolah melalui peta digital.
                    Periksa informasi sekolah dengan memilih marker
                    pada peta.
                </p>

                <span class="menu-action action-map">
                    Buka Peta Sekolah →
                </span>

            </a>

            <!-- Menu Pengguna -->
            <a href="{{ route('admin.users.index') }}"
               class="menu-card">

                <div class="menu-icon icon-user">
                    👥
                </div>

                <h3>Kelola Pengguna</h3>

                <p>
                    Tambahkan akun baru, atur role pengguna, perbarui
                    informasi akun, dan kelola akses pengguna aplikasi.
                </p>

                <span class="menu-action action-user">
                    Kelola Pengguna →
                </span>

            </a>

        </section>

    </main>

    <footer>
        SIG Sekolah &copy; {{ date('Y') }} - Sistem Informasi Geografis Pendataan Sekolah
    </footer>

</body>
</html>
