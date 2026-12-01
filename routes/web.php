
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\ManajemenPenggunaController;

use App\Models\SuratMasuk;
use App\Models\Disposisi;
use App\Models\SuratKeluar;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/login');
});

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// SEMUA ROUTE YANG MEMERLUKAN LOGIN
Route::middleware('auth')->group(function () {

    // =========================
    // DASHBOARD
    // =========================

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalSuratMasuk' => SuratMasuk::count(),
            'totalDisposisi' => Disposisi::count(),
            'totalSuratKeluar' => SuratKeluar::count(),
        ]);
    })->name('dashboard');


    // =========================
    // LOGOUT
    // =========================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // =========================
    // SURAT MASUK
    // =========================

    Route::get('/surat-masuk', [SuratMasukController::class, 'index'])
        ->name('surat-masuk.index');

    Route::get('/surat-masuk/create', [SuratMasukController::class, 'create'])
        ->name('surat-masuk.create');

    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])
        ->name('surat-masuk.store');

    Route::get('/surat-masuk/{id}', [SuratMasukController::class, 'show'])
        ->name('surat-masuk.show');

    Route::get('/surat-masuk/{id}/edit', [SuratMasukController::class, 'edit'])
        ->name('surat-masuk.edit');

    Route::put('/surat-masuk/{id}', [SuratMasukController::class, 'update'])
        ->name('surat-masuk.update');

    Route::delete('/surat-masuk/{id}', [SuratMasukController::class, 'destroy'])
        ->name('surat-masuk.destroy');


    // =========================
    // DISPOSISI
    // =========================

    Route::get('/disposisi', [DisposisiController::class, 'index'])
        ->name('disposisi.index');

    Route::get('/disposisi/create', [DisposisiController::class, 'create'])
        ->name('disposisi.create');

    Route::post('/disposisi', [DisposisiController::class, 'store'])
        ->name('disposisi.store');

    Route::put('/disposisi/{id}/tindak-lanjut', [DisposisiController::class, 'updateTindakLanjut'])
        ->name('disposisi.tindak-lanjut');


    // =========================
    // SURAT KELUAR
    // =========================

    Route::get('/surat-keluar', [SuratKeluarController::class, 'index'])
        ->name('surat-keluar.index');

    Route::get('/surat-keluar/create', [SuratKeluarController::class, 'create'])
        ->name('surat-keluar.create');

    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])
        ->name('surat-keluar.store');

    Route::get('/surat-keluar/{id}/edit', [SuratKeluarController::class, 'edit'])
        ->name('surat-keluar.edit');

    Route::put('/surat-keluar/{id}', [SuratKeluarController::class, 'update'])
        ->name('surat-keluar.update');

    // TU mengajukan surat kepada Kepala Sekolah
    Route::post('/surat-keluar/{id}/ajukan', [SuratKeluarController::class, 'ajukan'])
        ->name('surat-keluar.ajukan');

    // Kepala Sekolah menyetujui surat
    Route::post('/surat-keluar/{id}/setujui', [SuratKeluarController::class, 'setujui'])
        ->name('surat-keluar.setujui');

    // Kepala Sekolah meminta revisi
    Route::post('/surat-keluar/{id}/revisi', [SuratKeluarController::class, 'revisi'])
        ->name('surat-keluar.revisi');

    // TU/Admin menandai surat sudah dikirim
    Route::post('/surat-keluar/{id}/kirim', [SuratKeluarController::class, 'kirim'])
        ->name('surat-keluar.kirim');

    // TU/Admin mengarsipkan surat
    Route::post('/surat-keluar/{id}/arsipkan', [SuratKeluarController::class, 'arsipkan'])
        ->name('surat-keluar.arsipkan');


    // =========================
    // ARSIP SURAT
    // =========================

    Route::get('/arsip', [ArsipSuratController::class, 'index'])
        ->name('arsip.index');


    // =========================
    // MANAJEMEN PENGGUNA
    // KHUSUS ADMIN
    // =========================

    Route::get('/manajemen-pengguna', [ManajemenPenggunaController::class, 'index'])
        ->name('manajemen-pengguna.index');

    // Form tambah pengguna
    Route::get('/manajemen-pengguna/create', [ManajemenPenggunaController::class, 'create'])
        ->name('manajemen-pengguna.create');

    // Simpan pengguna baru
    Route::post('/manajemen-pengguna', [ManajemenPenggunaController::class, 'store'])
        ->name('manajemen-pengguna.store');

    // Form edit pengguna
    Route::get('/manajemen-pengguna/{id}/edit', [ManajemenPenggunaController::class, 'edit'])
        ->name('manajemen-pengguna.edit');

    // Perbarui pengguna
    Route::put('/manajemen-pengguna/{id}', [ManajemenPenggunaController::class, 'update'])
        ->name('manajemen-pengguna.update');

    // Hapus pengguna
    Route::delete('/manajemen-pengguna/{id}', [ManajemenPenggunaController::class, 'destroy'])
        ->name('manajemen-pengguna.destroy');

});
