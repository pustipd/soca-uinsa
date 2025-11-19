<?php

use Illuminate\Support\Facades\Route;
require __DIR__.'/auth.php';
require __DIR__.'/template.php';

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\IndikatorController;
use App\Http\Controllers\PengujiController;

Route::get('admin/dashboard', [AdminController::class, 'index']);

Route::prefix("ujian")->group(function() {
    Route::get('', [UjianController::class, 'index']);
    Route::get('create', [UjianController::class, 'create']);
    Route::post('store', [UjianController::class, 'store']);
});

Route::prefix("kriteria")->group(function() {
    Route::get('', [KriteriaController::class, 'index']);
    Route::get('create', [KriteriaController::class, 'create']);
    Route::post('store', [KriteriaController::class, 'store']);
});

Route::prefix("indikator")->group(function() {
    Route::get('', [IndikatorController::class, 'index']);
    Route::get('create', [IndikatorController::class, 'create']);
    Route::post('store', [IndikatorController::class, 'store']);
});

Route::get('exam-scheduled', [UjianController::class, 'listExamScheduled']);
Route::get('exam-scheduling/create', [UjianController::class, 'examScheduling']);
Route::post('exam-scheduling/store', [UjianController::class, 'doExamScheduling']);

Route::get('penguji/list-ujian', [PengujiController::class, 'index']);
Route::get('penguji/ujian/{id}', [PengujiController::class, 'exam']);

Route::get('/', function () {
    // dd(Route::current()->uri());
    return view('dashboard');
});
