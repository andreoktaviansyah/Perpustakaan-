<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;

Route::get('/', [LandingController::class, 'index']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// API endpoint for current date
Route::get('/api/current-date', function () {
    return response()->json(['date' => date('Y-m-d')]);
});

// Dashboard Routes
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/petugas/dashboard', [App\Http\Controllers\PetugasController::class, 'dashboard'])
        ->middleware('role:petugas')
        ->name('dashboard.petugas');

    Route::get('/user/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])
        ->middleware('role:user')
        ->name('dashboard.user');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // Search Route
        Route::get('search', [\App\Http\Controllers\Admin\SearchController::class, 'search'])->name('search');
        
        // API untuk real-time status (harus di atas resource route)
        Route::get('petugas/status', [\App\Http\Controllers\Admin\PetugasController::class, 'getStatus'])
            ->name('petugas.status');
        
        // API untuk notifikasi peminjaman baru
        Route::get('peminjaman/check-new', [\App\Http\Controllers\Admin\PeminjamanController::class, 'checkNew'])
            ->name('peminjaman.check-new');
        Route::post('peminjaman/mark-notified', [\App\Http\Controllers\Admin\PeminjamanController::class, 'markNotified'])
            ->name('peminjaman.mark-notified');
        Route::get('peminjaman/check-stock-update', [\App\Http\Controllers\Admin\PeminjamanController::class, 'checkStockUpdate'])
            ->name('peminjaman.check-stock-update');
        
        // API untuk notifikasi pengembalian baru
        Route::get('pengembalian/check-new', [\App\Http\Controllers\Admin\PengembalianController::class, 'checkNewPengembalian'])
            ->name('pengembalian.check-new');
        Route::post('pengembalian/mark-notified', [\App\Http\Controllers\Admin\PengembalianController::class, 'markReturnNotified'])
            ->name('pengembalian.mark-notified');
        
        // API untuk notifikasi pengembalian baru
        Route::get('pengembalian/check-new-return', [\App\Http\Controllers\Admin\PengembalianController::class, 'checkNewReturn'])
            ->name('pengembalian.check-new-return');
        Route::post('pengembalian/mark-return-notified', [\App\Http\Controllers\Admin\PengembalianController::class, 'markReturnNotified'])
            ->name('pengembalian.mark-return-notified');
            
        Route::resource('buku', \App\Http\Controllers\Admin\BukuController::class);
        Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class);
        Route::resource('petugas', \App\Http\Controllers\Admin\PetugasController::class);
        Route::resource('user', \App\Http\Controllers\Admin\UserController::class);
        Route::post('user/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('user.toggle-status');
        Route::post('user/{user}/reset-penalty', [\App\Http\Controllers\Admin\UserController::class, 'resetPenalty'])->name('user.reset-penalty');
        
        // Peminjaman Routes
        Route::get('peminjaman', [\App\Http\Controllers\Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('peminjaman/{id}/approve', [\App\Http\Controllers\Admin\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('peminjaman/{id}/reject', [\App\Http\Controllers\Admin\PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::delete('peminjaman/{id}', [\App\Http\Controllers\Admin\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
        
        // Pengembalian Routes
        Route::get('pengembalian', [\App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('pengembalian/{id}/process', [\App\Http\Controllers\Admin\PengembalianController::class, 'process'])->name('pengembalian.process');
        Route::delete('pengembalian/{id}', [\App\Http\Controllers\Admin\PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
        
        // Laporan Routes
        Route::get('laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak-buku', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakBuku'])->name('laporan.cetak-buku');
        Route::get('laporan/cetak-peminjaman', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPeminjaman'])->name('laporan.cetak-peminjaman');
        Route::get('laporan/cetak-pengembalian', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPengembalian'])->name('laporan.cetak-pengembalian');
        Route::get('laporan/cetak-user', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakUser'])->name('laporan.cetak-user');
        
        // Profil Routes
        Route::get('profil', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('profil.index');
        Route::put('profil', [\App\Http\Controllers\Admin\ProfilController::class, 'update'])->name('profil.update');
        Route::put('profil/password', [\App\Http\Controllers\Admin\ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
        Route::put('profil/petugas/{id}', [\App\Http\Controllers\Admin\ProfilController::class, 'updatePetugas'])->name('profil.updatePetugas');
        
        // Ulasan Routes
        Route::get('ulasan', [\App\Http\Controllers\Admin\UlasanController::class, 'index'])->name('ulasan.index');
        Route::delete('ulasan/{id}', [\App\Http\Controllers\Admin\UlasanController::class, 'destroy'])->name('ulasan.destroy');
    });

    // Petugas Routes
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        // Search Route
        Route::get('search', [\App\Http\Controllers\Petugas\SearchController::class, 'search'])->name('search');
        
        // API untuk notifikasi peminjaman baru
        Route::get('peminjaman/check-new', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'checkNew'])
            ->name('peminjaman.check-new');
        Route::post('peminjaman/mark-notified', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'markNotified'])
            ->name('peminjaman.mark-notified');
        Route::get('peminjaman/check-stock-update', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'checkStockUpdate'])
            ->name('peminjaman.check-stock-update');
        
        // API untuk notifikasi pengembalian baru
        Route::get('pengembalian/check-new', [\App\Http\Controllers\Petugas\PengembalianController::class, 'checkNewPengembalian'])
            ->name('pengembalian.check-new');
        Route::post('pengembalian/mark-notified', [\App\Http\Controllers\Petugas\PengembalianController::class, 'markReturnNotified'])
            ->name('pengembalian.mark-notified');
        
        // API untuk notifikasi pengembalian baru
        Route::get('pengembalian/check-new-return', [\App\Http\Controllers\Petugas\PengembalianController::class, 'checkNewReturn'])
            ->name('pengembalian.check-new-return');
        Route::post('pengembalian/mark-return-notified', [\App\Http\Controllers\Petugas\PengembalianController::class, 'markReturnNotified'])
            ->name('pengembalian.mark-return-notified');
        
        Route::resource('buku', \App\Http\Controllers\Petugas\BukuController::class);
        Route::resource('kategori', \App\Http\Controllers\Petugas\KategoriController::class);
        
        // Peminjaman Routes
        Route::get('peminjaman', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('peminjaman/{peminjaman}/approve', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('peminjaman/{peminjaman}/reject', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::delete('peminjaman/{peminjaman}', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
        
        // Pengembalian Routes
        Route::get('pengembalian', [\App\Http\Controllers\Petugas\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('pengembalian/{id}/process', [\App\Http\Controllers\Petugas\PengembalianController::class, 'process'])->name('pengembalian.process');
        Route::delete('pengembalian/{id}', [\App\Http\Controllers\Petugas\PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
        
        // Laporan Routes
        Route::get('laporan', [\App\Http\Controllers\Petugas\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak-buku', [\App\Http\Controllers\Petugas\LaporanController::class, 'cetakBuku'])->name('laporan.cetak-buku');
        Route::get('laporan/cetak-peminjaman', [\App\Http\Controllers\Petugas\LaporanController::class, 'cetakPeminjaman'])->name('laporan.cetak-peminjaman');
        Route::get('laporan/cetak-pengembalian', [\App\Http\Controllers\Petugas\LaporanController::class, 'cetakPengembalian'])->name('laporan.cetak-pengembalian');
        
        // Profil Routes
        Route::get('profil', [\App\Http\Controllers\Petugas\ProfilController::class, 'index'])->name('profil.index');
        Route::put('profil', [\App\Http\Controllers\Petugas\ProfilController::class, 'update'])->name('profil.update');
        
        // Ulasan Routes
        Route::get('ulasan', [\App\Http\Controllers\Petugas\UlasanController::class, 'index'])->name('ulasan.index');
        Route::delete('ulasan/{id}', [\App\Http\Controllers\Petugas\UlasanController::class, 'destroy'])->name('ulasan.destroy');
    });

    // User Routes
    Route::prefix('user')->name('user.')->middleware('role:user')->group(function () {
        // Search Route
        Route::get('search', [\App\Http\Controllers\User\SearchController::class, 'search'])->name('search');
        
        Route::resource('katalog', \App\Http\Controllers\User\KatalogController::class)->only(['index', 'show']);
        Route::get('katalog/check-stock-update', [\App\Http\Controllers\User\KatalogController::class, 'checkStockUpdate'])->name('katalog.check-stock-update');
        
        Route::resource('peminjaman', \App\Http\Controllers\User\PeminjamanController::class);
        Route::post('peminjaman/{peminjaman}/return', [\App\Http\Controllers\User\PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
        Route::get('peminjaman/{peminjaman}/cetak-bukti', [\App\Http\Controllers\User\PeminjamanController::class, 'cetakBukti'])->name('peminjaman.cetak-bukti');
        Route::resource('pengembalian', \App\Http\Controllers\User\PengembalianController::class)->only(['index', 'show']);
        Route::get('pengembalian/{pengembalian}/cetak-bukti', [\App\Http\Controllers\User\PengembalianController::class, 'cetakBukti'])->name('pengembalian.cetak-bukti');
        Route::get('ulasan', [\App\Http\Controllers\User\UlasanController::class, 'index'])->name('ulasan.index');
        Route::get('ulasan/create', [\App\Http\Controllers\User\UlasanController::class, 'create'])->name('ulasan.create');
        Route::post('ulasan', [\App\Http\Controllers\User\UlasanController::class, 'store'])->name('ulasan.store');
        Route::resource('bukti', \App\Http\Controllers\User\BuktiController::class)->only(['index']);
    });
});

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function () {
    // Logic untuk mengirim email reset password
    return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
})->name('password.email');
