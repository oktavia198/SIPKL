<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\IndustriController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\SiswaAreaController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/siswa',
            [SiswaController::class, 'index']
        );

        Route::get(
            '/admin/siswa/show/{id}',
            [SiswaController::class, 'show']
        );

        Route::get(
            '/admin/siswa/create',
            [SiswaController::class, 'create']
        );

        Route::post(
            '/admin/siswa/store',
            [SiswaController::class, 'store']
        );

        Route::get(
            '/admin/siswa/edit/{id}',
            [SiswaController::class, 'edit']
        );

        Route::post(
            '/admin/siswa/update/{id}',
            [SiswaController::class, 'update']
        );

        Route::get(
            '/admin/siswa/delete/{id}',
            [SiswaController::class, 'destroy']
        );

        /*
        |--------------------------------------------------------------------------
        | INDUSTRI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/industri',
            [IndustriController::class, 'index']
        );

        Route::get(
            '/admin/industri/show/{id}',
            [IndustriController::class, 'show']
        );

        Route::get(
            '/admin/industri/create',
            [IndustriController::class, 'create']
        );

        Route::post(
            '/admin/industri/store',
            [IndustriController::class, 'store']
        );

        Route::get(
            '/admin/industri/edit/{id}',
            [IndustriController::class, 'edit']
        );

        Route::post(
            '/admin/industri/update/{id}',
            [IndustriController::class, 'update']
        );

        Route::get(
            '/admin/industri/delete/{id}',
            [IndustriController::class, 'destroy']
)       ;

        /*
        |--------------------------------------------------------------------------
        | PENEMPATAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/penempatan',
            [PenempatanController::class, 'index']
        );

        Route::get(
            '/admin/penempatan/show/{id}',
            [PenempatanController::class, 'show']
        );

        Route::get(
            '/admin/penempatan/create',
            [PenempatanController::class, 'create']
        );

        Route::post(
            '/admin/penempatan/store',
            [PenempatanController::class, 'store']
        );

        Route::get(
            '/admin/penempatan/edit/{id}',
            [PenempatanController::class, 'edit']
        );

        Route::post(
            '/admin/penempatan/update/{id}',
            [PenempatanController::class, 'update']
        );

        Route::get(
            '/admin/penempatan/delete/{id}',
            [PenempatanController::class, 'destroy']
        );

        /*
        |--------------------------------------------------------------------------
        | JURNAL
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/jurnal',
            [JurnalController::class, 'index']
        );

        Route::get(
            '/admin/jurnal/cetak',
            [JurnalController::class, 'cetak']
        );

        Route::get(
            '/admin/jurnal/create',
            [JurnalController::class, 'create']
        );

        Route::post(
            '/admin/jurnal/store',
            [JurnalController::class, 'store']
        );

        Route::get(
            '/admin/jurnal/edit/{id}',
            [JurnalController::class, 'edit']
        );

        Route::post(
            '/admin/jurnal/update/{id}',
            [JurnalController::class, 'update']
        );

        Route::get(
            '/admin/jurnal/delete/{id}',
            [JurnalController::class, 'destroy']
)       ;

        /*
        |--------------------------------------------------------------------------
        | PENILAIAN
        |--------------------------------------------------------------------------
        |*/

        Route::get(
            '/admin/penilaian',
            [PenilaianController::class, 'index']
        );

        Route::get(
            '/admin/penilaian/create',
            [PenilaianController::class, 'create']
        );

        Route::post(
            '/admin/penilaian/store',
            [PenilaianController::class, 'store']
        );

        Route::get(
            '/admin/penilaian/edit/{id}',
            [PenilaianController::class, 'edit']
        );

        Route::post(
            '/admin/penilaian/update/{id}',
            [PenilaianController::class, 'update']
        );

        Route::get(
            '/admin/penilaian/delete/{id}',
            [PenilaianController::class, 'destroy']
        );

        /*
        |--------------------------------------------------------------------------
        | PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/presensi',
            [PresensiController::class, 'index']
        );

        Route::get(
            '/admin/presensi/rekap',
            [PresensiController::class, 'rekap']
        );

        Route::get(
            '/admin/presensi/cetak',
            [PresensiController::class, 'cetak']
        );

        Route::get(
            '/admin/presensi/create',
            [PresensiController::class, 'create']
        );

        Route::post(
            '/admin/presensi/store',
            [PresensiController::class, 'store']
        );

        Route::get(
            '/admin/presensi/edit/{id}',
            [PresensiController::class, 'edit']
        );

        Route::post(
            '/admin/presensi/update/{id}',
            [PresensiController::class, 'update']
        );

        Route::get(
            '/admin/presensi/delete/{id}',
            [PresensiController::class, 'destroy']
        );
    });

    /*
    |--------------------------------------------------------------------------
    | SISWA AREA
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:siswa'])->group(function () {

        Route::get(
            '/siswa/profil-pkl',
            [SiswaAreaController::class, 'profilPKL']
        );

        Route::get(
            '/siswa/jurnal',
            [SiswaAreaController::class, 'jurnalSaya']
        );

        Route::get(
            '/siswa/jurnal/create',
            [SiswaAreaController::class, 'tambahJurnal']
        );

        Route::post(
            '/siswa/jurnal/store',
            [SiswaAreaController::class, 'simpanJurnal']
        );

        Route::get(
            '/siswa/presensi',
            [SiswaAreaController::class, 'presensiSaya']
        );

        Route::post(
            '/siswa/check-in',
            [SiswaAreaController::class, 'checkIn']
        );

        Route::post(
            '/siswa/check-out',
            [SiswaAreaController::class, 'checkOut']
        );
    });
});

require __DIR__.'/auth.php';