<style>
    .form-card {
        max-width: 700px;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px #00000012;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        font-size: 14px;
    }

    .btn-simpan {
        background: #166534;
        color: white;
        padding: 11px 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-batal {
        display: inline-block;
        background: #64748b;
        color: white;
        padding: 11px 18px;
        border-radius: 5px;
        text-decoration: none;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="form-card">

    <div class="form-group">
        <label for="name">Nama Pengguna</label>
        <input type="text" id="name" name="name"
            value="{{ old('name', $user->name) }}"
            placeholder="Masukkan nama pengguna" required>

        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
            value="{{ old('email', $user->email) }}"
            placeholder="Masukkan email" required>

        @error('email')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="role">Role Pengguna</label>

        <select name="role" id="role" required>
            <option value="">-- Pilih Role --</option>

            <option value="admin"
                @selected(old('role', $user->role) === 'admin')>
                Admin
            </option>

            <option value="dinas"
                @selected(old('role', $user->role) === 'dinas')>
                Dinas Pendidikan
            </option>

            <option value="sekolah"
                @selected(old('role', $user->role ?? 'sekolah') === 'sekolah')>
                Operator Sekolah
            </option>
        </select>

        @error('role')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group" id="pilihan-sekolah">
        <label for="sekolah_id">Pilih Sekolah</label>

        <select name="sekolah_id" id="sekolah_id">
            <option value="">-- Pilih Sekolah --</option>

            @foreach ($sekolahs as $sekolah)
                <option value="{{ $sekolah->id }}"
                    @selected((string) old('sekolah_id', $user->sekolah_id) === (string) $sekolah->id)>
                    {{ $sekolah->npsn }} - {{ $sekolah->nama }}
                </option>
            @endforeach
        </select>

        @error('sekolah_id')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Kata Sandi</label>

        <input type="password" id="password" name="password"
            placeholder="{{ $user->exists ? 'Kosongkan jika tidak ingin mengganti' : 'Masukkan kata sandi' }}"
            {{ $user->exists ? '' : 'required' }}>

        @error('password')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi Kata Sandi</label>

        <input type="password" id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi kata sandi">
    </div>

    <button type="submit" class="btn-simpan">
        Simpan
    </button>

    <a href="{{ route('admin.users.index') }}" class="btn-batal">
        Batal
    </a>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const role = document.getElementById('role');
        const pilihanSekolah = document.getElementById('pilihan-sekolah');
        const sekolah = document.getElementById('sekolah_id');

        function aturPilihanSekolah() {
            const operatorSekolah = role.value === 'sekolah';

            pilihanSekolah.style.display = operatorSekolah ? 'block' : 'none';
            sekolah.required = operatorSekolah;
        }

        role.addEventListener('change', aturPilihanSekolah);
        aturPilihanSekolah();
    });
</script>
