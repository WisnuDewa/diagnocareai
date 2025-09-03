<?php

use App\Http\Controllers\admin\DiseaseController;
use App\Http\Controllers\admin\SymptomController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DiagnosisController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
})->name('home');

// Google OAuth Routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('diagnosa.index', [DiagnosisController::class, 'index'])->name('index');
    
    Route::prefix('diagnosis')->name('diagnosis.')->middleware('auth')->group(function () {
        Route::get('/', [DiagnosisController::class, 'index'])->name('index');               // /diagnosis
        Route::post('process', [DiagnosisController::class, 'process'])->name('process');    // /diagnosis/process
        Route::get('/history', [DiagnosisController::class, 'history'])->name('history');      // /diagnosis/history
        Route::get('/history/{history}', [DiagnosisController::class, 'show'])->name('show');  // /diagnosis/history/{history}
        // Route::get('/hi')
    });
});

//lihat detail
Route::get('/diagnosis/{id}', [DiagnosisController::class, 'show'])->name('diagnosis.show');


// Halaman Pakar
Route::get('/artikel', [DiagnosisController::class, 'artikel'])->name('artikel.index');
Route::post('/artikel', [DiagnosisController::class, 'process'])->name('artikel.process');
Route::get('/analisis', [DiagnosisController::class, 'analisis'])->name('analisis');
Route::post('/analisis', [DiagnosisController::class, 'process'])->name('analisis.process');
Route::get('/riwayat', [DiagnosisController::class, 'history'])->name('history');



// Halaman Tingkat Akurasi
Route::get('/akurasi', function () {
    return view('akurasi'); // pastikan file resources/views/akurasi.blade.php ada
})->name('akurasi');

Route::prefix('admin')->group(function () {
    // Admin Disease
    Route::get('/penyakit', [DiseaseController::class, 'index'])->name('admin-disease.index');
    Route::get('/penyakit/tambah', [DiseaseController::class,'create'])->name('admin-disease.create');
    Route::post('/penyakit', [DiseaseController::class,'store'])->name('admin-disease.store');
    Route::get('/penyakit/{disease}', [DiseaseController::class,'edit'])->name('admin-disease.edit');
    Route::patch('/penyakit/{disease}', [DiseaseController::class,'update'])->name('admin-disease.update');
    Route::delete('/penyakit/{disease}', [DiseaseController::class,'destroy'])->name('admin-disease.destroy');

    // Admin Symptom
    Route::get('/gejala', [SymptomController::class, 'index'])->name('admin-symptom.index');
    Route::get('/gejala/tambah', [SymptomController::class,'create'])->name('admin-symptom.create');
    Route::post('/gejala', [SymptomController::class,'store'])->name('admin-symptom.store');
    Route::get('/gejala/{symptom}', [SymptomController::class,'edit'])->name('admin-symptom.edit');
    Route::patch('/gejala/{symptom}', [SymptomController::class,'update'])->name('admin-symptom.update');
    Route::delete('/gejala/{symptom}', [SymptomController::class,'destroy'])->name('admin-symptom.destroy');
});