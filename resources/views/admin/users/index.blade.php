<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna - SIG Sekolah</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 15px;
        }

        h1 {
            color: #166534;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-tambah, .btn-cari {
            background: #166534;
        }

        .btn-reset {
            background: #64748b;
        }

        .btn-edit {
            color: #2563eb;
            text-decoration: none;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        th {
            background: #166534;
            color: white;
        }

        .empty {
            text-align: center;
            color: #64748b;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        .aksi {
            white-space: nowrap;
        }

        @media (max-width: 700px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
            }

            table {
                min-width: 750px;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Daftar Pengguna</h1>
            <p>Pengelolaan akun pengguna SIG Sekolah.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn btn-tambah">
            + Tambah Pengguna
        </a>
    </div>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET"
          action="{{ route('admin.users.index') }}"
          class="search-form">

        <select name="role">
            <option value="">Semua Role</option>

            <option value="admin" @selected(request('role') === 'admin')>
                Admin
            </option>

            <option value="dinas" @selected(request('role') === 'dinas')>
                Dinas Pendidikan
            </option>

            <option value="sekolah" @selected(request('role') === 'sekolah')>
                Operator Sekolah
            </option>
        </select>

        <button type="submit" class="btn btn-cari">
            Filter
        </button>

        <a href="{{ route('admin.users.index') }}" class="btn btn-reset">
            Reset
        </a>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Sekolah</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->roleLabel() }}</td>
                        <td>{{ $u->sekolah?->nama ?? '-' }}</td>

                        <td class="aksi">
                            <a href="{{ route('admin.users.edit', $u) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            @if (!$u->is(auth()->user()))
                                <form
                                    action="{{ route('admin.users.destroy', $u) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>

    <p>
        <a href="{{ route('admin.dashboard') }}">
            ← Kembali ke Dashboard Admin
        </a>
    </p>

</div>
</body>
</html>
