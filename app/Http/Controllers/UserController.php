<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index(Request $request)
    {
        $users = User::with('sekolah')
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // Menampilkan formulir tambah pengguna
    public function create()
    {
        return view('admin.users.create', [
            'user' => new User(),
            'sekolahs' => Sekolah::orderBy('nama')->get(),
        ]);
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

        if ($data['role'] !== User::ROLE_SEKOLAH) {
            $data['sekolah_id'] = null;
        }

        User::create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan formulir edit pengguna
    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
            'sekolahs' => Sekolah::orderBy('nama')->get(),
        ]);
    }

    // Memperbarui pengguna
    public function update(Request $request, User $user)
    {
        $data = $request->validate(
            $this->rules($request, $user->id)
        );

        // Mencegah admin mengubah role akun sendiri
        if (
            $user->is($request->user()) &&
            $data['role'] !== User::ROLE_ADMIN
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.',
                ]);
        }

        // Akun selain operator sekolah tidak memiliki sekolah_id
        if ($data['role'] !== User::ROLE_SEKOLAH) {
            $data['sekolah_id'] = null;
        }

        // Password tidak diganti jika kolom dikosongkan
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(Request $request, User $user)
    {
        // Mencegah admin menghapus akun sendiri
        if ($user->is($request->user())) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    // Aturan validasi
    private function rules(Request $request, ?int $id = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],

            'role' => [
                'required',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_DINAS,
                    User::ROLE_SEKOLAH,
                ]),
            ],

            'sekolah_id' => [
                Rule::requiredIf(
                    $request->input('role') === User::ROLE_SEKOLAH
                ),
                'nullable',
                'exists:sekolahs,id',
            ],

            'password' => [
                $id === null ? 'required' : 'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }
}
