<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #166534;
            margin-top: 0;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .school-info {
            background: #f0fdf4;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
        }

        .save {
            background: #166534;
            color: white;
        }

        .back {
            background: #64748b;
            color: white;
            margin-left: 8px;
        }

        .save:hover {
            background: #14532d;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Profil Sekolah</h1>
    <p class="subtitle">
        Lengkapi informasi tambahan mengenai sekolah.
    </p>

    <div class="school-info">
        <strong>Nama Sekolah:</strong>
        {{ $sekolah->nama }}<br>

        <strong>NPSN:</strong>
        {{ $sekolah->npsn }}<br>

        <strong>Jenjang:</strong>
        {{ $sekolah->jenjang }}
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('sekolah.profil.update', $sekolah->id) }}">

        @csrf
        @method('PUT')

        <label for="kepala_sekolah">Nama Kepala Sekolah</label>
        <input type="text"
               id="kepala_sekolah"
               name="kepala_sekolah"
               value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}">

        <label for="email">Email Sekolah</label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email', $profil->email) }}">

        <label for="website">Website Sekolah</label>
        <input type="text"
               id="website"
               name="website"
               value="{{ old('website', $profil->website) }}"
               placeholder="https://contoh.sch.id">

        <label for="tahun_berdiri">Tahun Berdiri</label>
        <input type="number"
               id="tahun_berdiri"
               name="tahun_berdiri"
               value="{{ old('tahun_berdiri', $profil->tahun_berdiri) }}">

        <label for="akreditasi">Akreditasi</label>
        <select id="akreditasi" name="akreditasi">
            <option value="">-- Pilih Akreditasi --</option>

            @foreach (['A', 'B', 'C', 'Belum Terakreditasi'] as $pilihan)
                <option value="{{ $pilihan }}"
                    {{ old('akreditasi', $profil->akreditasi) == $pilihan ? 'selected' : '' }}>
                    {{ $pilihan }}
                </option>
            @endforeach
        </select>

        <label for="jumlah_siswa">Jumlah Siswa</label>
        <input type="number"
               id="jumlah_siswa"
               name="jumlah_siswa"
               min="0"
               value="{{ old('jumlah_siswa', $profil->jumlah_siswa) }}">

        <label for="jumlah_guru">Jumlah Guru</label>
        <input type="number"
               id="jumlah_guru"
               name="jumlah_guru"
               min="0"
               value="{{ old('jumlah_guru', $profil->jumlah_guru) }}">

        <label for="deskripsi">Deskripsi Sekolah</label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  placeholder="Tuliskan gambaran umum sekolah...">{{ old('deskripsi', $profil->deskripsi) }}</textarea>

        <button type="submit" class="button save">
            Simpan Profil
        </button>

        <a href="{{ url('/peta') }}" class="button back">
            Kembali ke Peta
        </a>

    </form>

</div>

</body>
</html>
