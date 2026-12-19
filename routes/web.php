<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilSekolahController;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Peta)
|--------------------------------------------------------------------------
*/
Route::controller(PetaController::class)->group(function () {
    Route::get('/', 'index')->name('peta.index');
    Route::get('/pencarian', 'cari')->name('peta.cari');
    Route::get('/klaster', 'klaster')->name('peta.klaster');
    Route::get('/peta-panas', 'panas')->name('peta.panas');
    Route::get('/wilayah', 'wilayah')->name('peta.wilayah');
    Route::get('/rute', 'rute')->name('peta.rute');
    Route::get('/cek-alamat', 'alamat')->name('peta.alamat');
    Route::get('/data/sekolah', 'geojson')->name('peta.data');
    Route::get('/data/wilayah', 'geojsonWilayah')->name('peta.data.wilayah');
});

/*
|--------------------------------------------------------------------------
| Dashboard Operator Sekolah
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Hak Akses Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [SekolahController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('users', UserController::class)
            ->except(['show']);

    });

/*
|--------------------------------------------------------------------------
| Hak Akses Dinas Pendidikan
|--------------------------------------------------------------------------
*/

Route::prefix('dinas')
    ->name('dinas.')
    ->middleware(['auth', 'role:dinas'])
    ->group(function () {

        Route::resource('sekolah', SekolahController::class)
            ->except(['show']);

    });

/*
|--------------------------------------------------------------------------
| Hak Akses Operator Sekolah
|--------------------------------------------------------------------------
*/

Route::prefix('operator')
    ->name('operator.')
    ->middleware(['auth', 'role:sekolah'])
    ->group(function () {

        Route::get('/sekolah', [SekolahController::class, 'index'])
            ->name('sekolah.index');

        Route::get('/sekolah/{sekolah}/edit', [SekolahController::class, 'edit'])
            ->name('sekolah.edit');

        Route::put('/sekolah/{sekolah}', [SekolahController::class, 'update'])
            ->name('sekolah.update');

    });

/*
|--------------------------------------------------------------------------
| Profil Sekolah
|--------------------------------------------------------------------------
*/

Route::prefix('sekolah')
    ->middleware(['auth', 'role:dinas,sekolah'])
    ->group(function () {

        Route::get('/{sekolah}/profil', [ProfilSekolahController::class, 'edit'])
            ->name('sekolah.profil.edit');

        Route::put('/{sekolah}/profil', [ProfilSekolahController::class, 'update'])
            ->name('sekolah.profil.update');

    });

/*
|--------------------------------------------------------------------------
| Profil Pengguna
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
