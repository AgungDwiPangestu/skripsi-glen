<?php

use App\Http\Controllers\AhpController;
use App\Http\Controllers\CalonAtletController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TopsisController;
use App\Models\Bobot;
use App\Models\CalonAtlet;
use App\Models\Kriteria;
use App\Models\Periode;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard', [
        'jumlahKriteria' => Kriteria::count(),
        'bobotLengkap' => Kriteria::count() > 0 && Bobot::count() === Kriteria::count(),
        'jumlahPeriode' => Periode::count(),
        'jumlahCalon' => CalonAtlet::count(),
        'periodeTerbaru' => Periode::withCount('calonAtlet')->latest()->first(),
    ]))->name('dashboard');

    Route::resource('kriteria', KriteriaController::class)->except('show')->parameters(['kriteria' => 'kriteria']);
    Route::resource('periode', PeriodeController::class)->parameters(['periode' => 'periode']);
    Route::resource('periode.calon', CalonAtletController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->shallow();

    Route::get('/ahp', [AhpController::class, 'index'])->name('ahp.index');
    Route::post('/ahp', [AhpController::class, 'store'])->name('ahp.store');

    Route::get('/periode/{periode}/topsis', [TopsisController::class, 'show'])->name('topsis.show');
    Route::post('/periode/{periode}/topsis', [TopsisController::class, 'store'])->name('topsis.store');
    Route::get('/periode/{periode}/laporan', [TopsisController::class, 'laporan'])->name('topsis.laporan');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
