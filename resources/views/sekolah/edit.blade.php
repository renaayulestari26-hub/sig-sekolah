<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sekolah - SIG Sekolah</title>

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

        input:disabled {
            background: #e2e8f0;
            color: #64748b;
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

        .info {
            background: #dbeafe;
            color: #1e40af;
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

        <h1>Edit Data Sekolah</h1>

        <p>Silakan perbarui informasi sekolah sesuai kebutuhan.</p>

        @if (Auth::user()->isSekolah())
            <div class="info">
                Anda hanya dapat memperbarui informasi sekolah yang
                terhubung dengan akun Anda. NPSN tidak dapat diubah.
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                <strong>Data belum dapat diperbarui:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $operator = Auth::user()->isSekolah();
        @endphp

        <form
            action="{{ $operator
                ? route('operator.sekolah.update', $sekolah->id)
                : route('dinas.sekolah.update', $sekolah->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            @if (!$operator)
                <div class="form-group">
                    <label>NPSN <span class="required">*</span></label>
                    <input
                        type="text"
                        name="npsn"
                        maxlength="8"
                        value="{{ old('npsn', $sekolah->npsn) }}"
                        required>
                </div>
            @else
                <div class="form-group">
                    <label>NPSN</label>
                    <input
                        type="text"
                        value="{{ $sekolah->npsn }}"
                        disabled>
                </div>
            @endif

            <div class="form-group">
                <label>Nama Sekolah <span class="required">*</span></label>
                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $sekolah->nama) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Jenjang <span class="required">*</span></label>
                <select name="jenjang" required>
                    @foreach (['SD', 'SMP', 'SMA', 'SMK'] as $jenjang)
                        <option
                            value="{{ $jenjang }}"
                            @selected(old('jenjang', $sekolah->jenjang) == $jenjang)>
                            {{ $jenjang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" required>
                    @foreach (['Negeri', 'Swasta'] as $status)
                        <option
                            value="{{ $status }}"
                            @selected(old('status', $sekolah->status) == $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Alamat <span class="required">*</span></label>
                <textarea name="alamat" required>{{ old('alamat', $sekolah->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label>Kecamatan <span class="required">*</span></label>
                <input
                    type="text"
                    name="kecamatan"
                    value="{{ old('kecamatan', $sekolah->kecamatan) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input
                    type="text"
                    name="telepon"
                    value="{{ old('telepon', $sekolah->telepon) }}">
            </div>

            <div class="form-group">
                <label>Latitude <span class="required">*</span></label>
                <input
                    type="number"
                    step="any"
                    name="latitude"
                    value="{{ old('latitude', $sekolah->latitude) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Longitude <span class="required">*</span></label>
                <input
                    type="number"
                    step="any"
                    name="longitude"
                    value="{{ old('longitude', $sekolah->longitude) }}"
                    required>
            </div>

            <button type="submit" class="btn btn-simpan">
                Simpan Perubahan
            </button>

            <a
                href="{{ $operator
                    ? route('operator.sekolah.index')
                    : route('dinas.sekolah.index') }}"
                class="btn btn-kembali">
                Kembali
            </a>

        </form>

    </div>
</body>
</html>
