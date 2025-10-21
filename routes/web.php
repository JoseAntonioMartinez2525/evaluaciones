<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvaluadorController;

// Página raíz → redirige al login
Route::get('/', function () {
    return redirect('/login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Evaluador (rutas protegidas)
Route::middleware(['auth', 'role:evaluador'])->group(function () {
    Route::get('/evaluador', [EvaluadorController::class, 'index'])->name('evaluador.home');
    Route::post('/evaluador/signature', [EvaluadorController::class, 'storeSignature'])->name('evaluador.signature');
});


// 🧭 Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.home');
    // Vista previa del PDF (se abre en el navegador)
    Route::get('/admin/report/preview/{id}', [AdminController::class, 'previewPDF'])
        ->name('admin.preview.pdf');

    // Descarga directa del PDF
    Route::get('/admin/report/download/{id}', [AdminController::class, 'downloadPDF'])
        ->name('admin.download.pdf');
});