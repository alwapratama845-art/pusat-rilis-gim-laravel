<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminUserController;


// =====================================
// LOGIN
// =====================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// =====================================
// REGISTER
// =====================================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');


// =====================================
// LOGOUT
// =====================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =====================================
// SEMUA HALAMAN WAJIB LOGIN
// =====================================

Route::middleware('auth')->group(function () {

    // HALAMAN UTAMA
    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    Route::get('/katalog', [HomeController::class, 'katalog'])
        ->name('katalog');

    Route::get('/detail-game/{game}', [HomeController::class, 'detailGame'])
        ->name('detail-game');

    Route::get('/tentang', function () {
        return view('tentang');
    })->name('tentang');


    // =================================
    // PROFIL PENGGUNA
    // =================================

    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');

    Route::get('/favorit', function () {
        return view('favorit');
    })->name('favorit');

    Route::get('/riwayat', function () {
        return view('riwayat');
    })->name('riwayat');

    Route::get('/pengaturan', function () {
        return view('pengaturan');
    })->name('pengaturan');


    // =================================
    // UBAH PROFIL
    // =================================

    Route::get('/ubah-profil', [AuthController::class, 'showEditProfile'])
        ->name('profil.edit');

    Route::put('/ubah-profil', [AuthController::class, 'updateProfile'])
        ->name('profil.update');


    // =================================
    // GANTI PASSWORD
    // =================================

    Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])
        ->name('password.edit');

    Route::put('/ganti-password', [AuthController::class, 'updatePassword'])
        ->name('password.update');


    // =================================
    // NOTIFIKASI
    // =================================

    Route::get('/notifikasi', function () {
        return view('notifikasi');
    })->name('notifikasi');

    Route::post('/notifikasi', function (Request $request) {

        session([
            'notifikasi' => [
                'game_baru' => $request->boolean('game_baru'),
                'game_favorit' => $request->boolean('game_favorit'),
                'pengumuman' => $request->boolean('pengumuman'),
            ],
        ]);

        return redirect()
            ->route('notifikasi')
            ->with('success', 'Pengaturan notifikasi berhasil disimpan!');

    })->name('notifikasi.update');


    // =================================
    // TEMA TAMPILAN
    // =================================

    Route::get('/tema', function () {
        return view('tema');
    })->name('tema');

    Route::post('/tema', function (Request $request) {

        $request->validate([
            'tema' => ['required', 'in:gelap,terang,sistem'],
        ]);

        session(['tema_tampilan' => $request->tema]);

        return redirect()
            ->route('tema')
            ->with('success', 'Tema tampilan berhasil disimpan!');

    })->name('tema.update');


    // =================================
    // ADMIN
    // =================================

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [AdminController::class, 'index'])
                ->name('dashboard');

            // KELOLA GAME
            Route::resource('games', AdminGameController::class)
                ->except(['show'])
                ->names('games');

            // KELOLA KATEGORI
            Route::resource('categories', AdminCategoryController::class)
                ->except(['show'])
                ->names('categories');

            // KELOLA USER
            Route::resource('users', AdminUserController::class)
                ->only(['index', 'store', 'update', 'destroy'])
                ->names('users');

        });

});
