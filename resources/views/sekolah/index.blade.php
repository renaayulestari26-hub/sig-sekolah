<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Sekolah - SIG Sekolah</title>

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
            background: linear-gradient(120deg, #14532d, #15803d, #16a34a);
            color: white;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(21, 128, 61, .15);
        }

        .brand h1 {
            font-size: 24px;
            margin-bottom: 7px;
            font-weight: 800;
        }

        .brand p {
            color: #dcfce7;
            font-size: 13px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-detail {
            text-align: right;
        }

        .user-detail strong {
            display: block;
            margin-bottom: 5px;
        }

        .user-detail span {
            font-size: 12px;
            color: #dcfce7;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .btn-logout {
            background: #dc2626;
        }

        .btn-logout:hover {
            background: #b91c1c;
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
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,.04);
        }

        .welcome h2 {
            font-size: 25px;
            color: #14532d;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
        }

        .role-badge {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,.04);
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,.08);
        }

        .summary-icon {
            font-size: 27px;
            margin-bottom: 13px;
        }

        .summary-card h3 {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .summary-card strong {
            font-size: 28px;
            color: #15803d;
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 18px;
            color: #1e293b;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .quick-card {
            display: block;
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #1e293b;
            box-shadow: 0 4px 12px rgba(0,0,0,.04);
            transition: .2s;
        }

        .quick-card:hover {
            transform: translateY(-4px);
            border-color: #86efac;
            box-shadow: 0 10px 20px rgba(0,0,0,.08);
        }

        .quick-icon {
            font-size: 29px;
            margin-bottom: 13px;
        }

        .quick-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .quick-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .quick-link {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
            background: #15803d;
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .quick-link.blue {
            background: #2563eb;
        }

        .data-panel {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,.04);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .panel-header h2 {
            font-size: 19px;
            color: #1e293b;
        }

        .btn-tambah {
            background: #15803d;
        }

        .btn-tambah:hover {
            background: #166534;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
        }

        .search-form input:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px #dcfce7;
        }

        .btn-cari {
            background: #15803d;
        }

        .btn-reset {
            background: #64748b;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            background: #166534;
            color: white;
            font-weight: 700;
        }

        tbody tr:hover {
            background: #f0fdf4;
        }

        .aksi {
            white-space: nowrap;
        }

        .btn-edit {
            background: #2563eb;
            padding: 8px 11px;
            margin: 2px;
        }

        .btn-profil {
            background: #0d9488;
            padding: 8px 11px;
            margin: 2px;
        }

        .btn-hapus {
            background: #dc2626;
            padding: 8px 11px;
            margin: 2px;
        }

        .btn-edit:hover {
            background: #1d4ed8;
        }

        .btn-profil:hover {
            background: #0f766e;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .pesan {
            padding: 14px;
            margin-bottom: 18px;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
        }

        .error {
            padding: 14px;
            margin-bottom: 18px;
            border-radius: 9px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        .pagination {
            margin-top: 22px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #166534;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back-link:hover {
            text-decoration: underline;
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

            .user-info {
                width: 100%;
                justify-content: space-between;
            }

            main {
                padding: 25px 15px;
            }

            .quick-menu {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .data-panel {
                padding: 17px;
            }
        }
        /* Memperbaiki ukuran ikon pagination Laravel */
nav[role="navigation"] svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    display: inline-block;
}

/* Merapikan tampilan pagination */
nav[role="navigation"] {
    font-size: 14px;
}
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="brand">
            <h1>🏫 SIG SEKOLAH</h1>
            <p>Sistem Informasi Geografis Pendataan Sekolah</p>
        </div>

        <div class="user-info">
            <div class="user-detail">
                <strong>{{ Auth::user()->name }}</strong>
                <span>{{ Auth::user()->roleLabel() }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="btn btn-logout"
                    onclick="return confirm('Apakah kamu yakin ingin logout?')">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main>

        <!-- Sambutan -->
        <section class="welcome">
            <h2>
                @if (Auth::user()->isDinas())
                    Selamat Datang, Dinas Pendidikan!
                @else
                    Selamat Datang!
                @endif
            </h2>

            <p>
                Selamat datang di halaman pengelolaan data sekolah.
                Melalui sistem ini, Anda dapat memantau, mengelola,
                dan memperbarui informasi sekolah serta melihat
                persebaran lokasi sekolah melalui peta digital.
            </p>

            <span class="role-badge">
                {{ Auth::user()->roleLabel() }}
            </span>
        </section>

        <!-- Ringkasan -->
        <h2 class="section-title">📊 Ringkasan Data</h2>

        <section class="summary">

            <div class="summary-card">
                <div class="summary-icon">🏫</div>
                <h3>
                    {{ Auth::user()->isDinas() ? 'Total Sekolah Terdaftar' : 'Sekolah Terhubung' }}
                </h3>
                <strong>{{ $sekolahs->total() }}</strong>
            </div>

            <div class="summary-card">
                <div class="summary-icon">📄</div>
                <h3>Data Ditampilkan</h3>
                <strong>{{ $sekolahs->count() }}</strong>
            </div>

        </section>

        <!-- Menu Cepat -->
        <h2 class="section-title">Menu Utama</h2>

        <section class="quick-menu">

            <a href="{{ route('peta.index') }}" class="quick-card">
                <div class="quick-icon">🗺️</div>

                <h3>Peta Sekolah</h3>

                <p>
                    Lihat persebaran lokasi sekolah dan informasi
                    sekolah melalui peta digital.
                </p>

                <span class="quick-link">
                    Buka Peta Sekolah →
                </span>
            </a>

            @if (Auth::user()->isDinas())
                <a href="{{ route('dinas.sekolah.create') }}" class="quick-card">
                    <div class="quick-icon">➕</div>

                    <h3>Tambah Data Sekolah</h3>

                    <p>
                        Tambahkan data sekolah baru ke dalam
                        sistem informasi geografis.
                    </p>

                    <span class="quick-link blue">
                        Tambah Sekolah →
                    </span>
                </a>
            @endif

        </section>

        <!-- Pesan -->
        @if (session('success'))
            <div class="pesan">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Data -->
        <section class="data-panel">

            <div class="panel-header">
                <h2>🏫 Daftar Data Sekolah</h2>

                @if (Auth::user()->isDinas())
                    <a href="{{ route('dinas.sekolah.create') }}"
                       class="btn btn-tambah">
                        + Tambah Data Sekolah
                    </a>
                @endif
            </div>

            <!-- Pencarian -->
            <form action="{{ Auth::user()->isDinas()
                    ? route('dinas.sekolah.index')
                    : route('operator.sekolah.index') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama sekolah, NPSN, atau kecamatan..."
                >

                <button type="submit" class="btn btn-cari">
                    Cari
                </button>

                <a href="{{ Auth::user()->isDinas()
                        ? route('dinas.sekolah.index')
                        : route('operator.sekolah.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>
            </form>

            <!-- Tabel -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Alamat</th>
                            <th>Jenjang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sekolahs as $sekolah)
                            <tr>
                                <td>
                                    {{ $sekolahs->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $sekolah->nama }}</strong>
                                </td>

                                <td>{{ $sekolah->npsn ?? '-' }}</td>

                                <td>{{ $sekolah->alamat ?? '-' }}</td>

                                <td>{{ $sekolah->jenjang ?? '-' }}</td>

                                <td class="aksi">

                                    @if (Auth::user()->isDinas())

                                        <a href="{{ route('dinas.sekolah.edit', $sekolah->id) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <a href="{{ route('sekolah.profil.edit', $sekolah->id) }}"
                                           class="btn btn-profil">
                                            Profil
                                        </a>

                                        <form
                                            action="{{ route('dinas.sekolah.destroy', $sekolah->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus data sekolah ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-hapus">
                                                Hapus
                                            </button>
                                        </form>

                                    @elseif (Auth::user()->isSekolah())

                                        <a href="{{ route('operator.sekolah.edit', $sekolah->id) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <a href="{{ route('sekolah.profil.edit', $sekolah->id) }}"
                                           class="btn btn-profil">
                                            Profil
                                        </a>

                                    @endif

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data sekolah yang dapat ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $sekolahs->links() }}
            </div>

        </section>

    </main>

    <footer>
        SIG Sekolah &copy; {{ date('Y') }} - Sistem Informasi Geografis Pendataan Sekolah
    </footer>

</body>
</html>
