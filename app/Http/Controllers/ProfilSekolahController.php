<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProfilSekolahController extends Controller
{
    /**
     * Menampilkan formulir profil sekolah.
     */
    public function edit(Sekolah $sekolah)
    {
        Gate::authorize('update', $sekolah);

        $profil = $sekolah->profilSekolah;

        if (!$profil) {
            $profil = new \App\Models\ProfilSekolah();
        }

        return view('sekolah.profil.edit', compact('sekolah', 'profil'));
    }

    /**
     * Memperbarui profil sekolah.
     */
    public function update(Request $request, Sekolah $sekolah)
    {
        Gate::authorize('update', $sekolah);

        $data = $request->validate([
            'kepala_sekolah' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'jumlah_siswa' => ['nullable', 'integer', 'min:0'],
            'jumlah_guru' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $profil = $sekolah->profilSekolah()->firstOrNew();

        $profil->fill($data);
        $profil->save();

        return redirect()
            ->route('sekolah.profil.edit', $sekolah->id)
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
