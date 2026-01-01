<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isTeacher()) {
        return redirect()->route('teacher.dashboard');
    } elseif ($user->isStudent()) {
        return redirect()->route('student.dashboard');
    }
    
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers');
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::get('/kelas', [AdminController::class, 'kelas'])->name('kelas');
        Route::get('/jenis-kursus', [AdminController::class, 'jenisKursus'])->name('jenis-kursus');
        Route::get('/pendaftaran', [AdminController::class, 'pendaftaran'])->name('pendaftaran');
        
        // Delete actions
        Route::delete('/teachers/{id}', [AdminController::class, 'deleteTeacher'])->name('teachers.delete');
        Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
        
        // Update status pembayaran
        Route::post('/pendaftaran/{id}/update-status', [AdminController::class, 'updateStatusPembayaran'])->name('pendaftaran.update-status');
    });

// Teacher Routes
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        Route::get('/kelas', [TeacherController::class, 'kelas'])->name('kelas');
        Route::post('/kelas/create', [TeacherController::class, 'createKelas'])->name('kelas.create');
        Route::get('/peserta/daftar', [TeacherController::class, 'daftarPeserta'])->name('peserta.daftar');
        Route::get('/peserta/{kelas_id}', [TeacherController::class, 'peserta'])->name('peserta');
    });

// Student Routes - DIPERBAIKI
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/kelas', [StudentController::class, 'kelas'])->name('kelas');
        Route::get('/daftar-kelas', [StudentController::class, 'daftarKelas'])->name('daftar-kelas');
        Route::post('/daftar/{kelas_id}', [StudentController::class, 'daftar'])->name('daftar');
        Route::get('/pendaftaran', [StudentController::class, 'pendaftaran'])->name('pendaftaran');
        Route::get('/riwayat-kelas', [StudentController::class, 'riwayatKelas'])->name('riwayat-kelas');
    });

// Profile Routes (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';