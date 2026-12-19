<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sekolah extends Model
{
    protected $table = 'sekolahs';

    protected $fillable = [
        'npsn',
        'nama',
        'jenjang',
        'status',
        'alamat',
        'kecamatan',
        'telepon',
        'latitude',
        'longitude',
    ];

    /**
     * Relasi sekolah dengan akun pengguna.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi sekolah dengan profil sekolah.
     */
    public function profilSekolah(): HasOne
    {
        return $this->hasOne(ProfilSekolah::class);
    }

    /**
     * Relasi profil untuk kebutuhan peta publik.
     */
    public function profil(): HasOne
    {
        return $this->hasOne(ProfilSekolah::class);
    }
}
