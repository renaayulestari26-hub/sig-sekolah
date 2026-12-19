<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Sekolah - SIG Sekolah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 700px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #166534;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-simpan {
            background: #166534;
        }

        .btn-kembali {
            background: #64748b;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        .required {
            color: #dc2626;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Tambah Data Sekolah</h1>
        <p>Silakan masukkan informasi sekolah yang akan ditambahkan.</p>

        @if ($errors->any())
            <div class="error">
                <strong>Data belum dapat disimpan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dinas.sekolah.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>NPSN <span class="required">*</span></label>
                <input type="text" name="npsn"
                    value="{{ old('npsn') }}"
                    maxlength="8" required>
            </div>

            <div class="form-group">
                <label>Nama Sekolah <span class="required">*</span></label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Jenjang <span class="required">*</span></label>
                <select name="jenjang" required>
                    <option value="">-- Pilih Jenjang --</option>
                    @foreach (['SD', 'SMP', 'SMA', 'SMK'] as $jenjang)
                        <option value="{{ $jenjang }}"
                            @selected(old('jenjang') == $jenjang)>
                            {{ $jenjang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" required>
                    <option value="">-- Pilih Status --</option>
                    @foreach (['Negeri', 'Swasta'] as $status)
                        <option value="{{ $status }}"
                            @selected(old('status') == $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Alamat <span class="required">*</span></label>
                <textarea name="alamat" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label>Kecamatan <span class="required">*</span></label>
                <input type="text" name="kecamatan"
                    value="{{ old('kecamatan') }}" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon"
                    value="{{ old('telepon') }}">
            </div>

            <div class="form-group">
                <label>Latitude <span class="required">*</span></label>
                <input type="number" step="any" name="latitude"
                    value="{{ old('latitude') }}" required>
            </div>

            <div class="form-group">
                <label>Longitude <span class="required">*</span></label>
                <input type="number" step="any" name="longitude"
                    value="{{ old('longitude') }}" required>
            </div>

            <button type="submit" class="btn btn-simpan">
                Simpan Data
            </button>

            <a href="{{ route('dinas.sekolah.index') }}"
                class="btn btn-kembali">
                Kembali
            </a>
        </form>

    </div>
</body>
</html>
