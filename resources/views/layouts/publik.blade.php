<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIG Sekolah') - SIG Sekolah Banjarmasin</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @stack('styles')
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .header {
            height: 56px;
            min-height: 56px;
            background: #166534;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            gap: 12px;
        }
        .header .brand {
            font-weight: 700;
            font-size: 16px;
            white-space: nowrap;
            color: #fff;
            text-decoration: none;
            margin-right: 8px;
        }
        .header .nav {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
            overflow-x: auto;
        }
        .header .nav a {
            color: #dcfce7;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            white-space: nowrap;
        }
        .header .nav a:hover { background: rgba(255,255,255,0.12); color: #fff; }
        .header .nav a.aktif { background: #fff; color: #166534; font-weight: 700; }
        .header .auth a {
            color: #166534;
            background: #fff;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }
        .header .auth a:hover { background: #dcfce7; }
        main {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: #fff;
            border-bottom: 1px solid #d1d5db;
            flex-wrap: wrap;
            font-size: 14px;
        }
        .toolbar label { font-weight: 600; color: #334155; }
        .toolbar select, .toolbar input[type="text"], .toolbar input[type="search"] {
            padding: 7px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 14px;
            background: #fff;
        }
        .toolbar button, .btn {
            padding: 7px 14px;
            border: none;
            border-radius: 4px;
            background: #166534;
            color: #fff;
            font-size: 13px;
            cursor: pointer;
        }
        .toolbar button:hover, .btn:hover { background: #14532d; }
        .toolbar .btn-secondary {
            background: #64748b;
        }
        .toolbar .btn-secondary:hover { background: #475569; }
        .toolbar .muted { color: #64748b; font-size: 13px; }
        .peta {
            flex: 1;
            min-height: 300px;
            width: 100%;
        }
        .panel {
            position: absolute;
            z-index: 1000;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.5;
        }
        .status-peta {
            padding: 8px 14px;
            font-size: 13px;
            color: #334155;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        .ikon-angka {
            width: 30px; height: 30px;
            border-radius: 50%;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            line-height: 30px;
            text-align: center;
            border: 2px solid #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.4);
        }
        .ikon-angka-wrap { background: transparent; border: none; }
        .panel h3 { margin: 0 0 8px; font-size: 14px; color: #166534; }
        .legend-row { display: flex; align-items: center; gap: 8px; margin: 4px 0; }
        .legend-swatch { width: 18px; height: 12px; border-radius: 2px; border: 1px solid rgba(0,0,0,0.15); flex-shrink: 0; }
        .legend-bar { height: 12px; border-radius: 2px; background: linear-gradient(to right, #2563eb, #06b6d4, #84cc16, #facc15, #dc2626); margin: 6px 0 2px; }
        .legend-labels { display: flex; justify-content: space-between; font-size: 11px; color: #64748b; }
        @media (max-width: 800px) {
            .header { height: auto; min-height: 56px; flex-wrap: wrap; padding: 8px 12px; }
            .header .nav { order: 3; width: 100%; padding-bottom: 4px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <a class="brand" href="{{ route('peta.index') }}">SIG Sekolah</a>
        <nav class="nav">
            @php
                $menu = [
                    'peta.index' => 'Peta Sekolah',
                    'peta.cari' => 'Pencarian',
                    'peta.klaster' => 'Klaster',
                    'peta.panas' => 'Peta Panas',
                    'peta.wilayah' => 'Wilayah',
                    'peta.rute' => 'Rute',
                    'peta.alamat' => 'Cek Lokasi',
                ];
            @endphp
            @foreach ($menu as $nama => $label)
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}" class="{{ request()->routeIs($nama) ? 'aktif' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="auth">
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        window.PETA_URL = {
            data: @json(route('peta.data')),
            wilayah: @json(Route::has('peta.data.wilayah') ? route('peta.data.wilayah') : url('/data/wilayah'))
        };
    </script>
    <script src="{{ asset('js/peta.js') }}"></script>
    @stack('scripts')
</body>
</html>
