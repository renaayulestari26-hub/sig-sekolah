<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolahs';

    protected $fillable = [
        'sekolah_id',
        'kepala_sekolah',
        'email',
        'website',
        'tahun_berdiri',
        'akreditasi',
        'jumlah_siswa',
        'jumlah_guru',
        'deskripsi',
    ];

    /**
     * Relasi profil sekolah dengan data sekolah.
     */
    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }
}
