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

// ====================
// ADMIN ROUTES
// ====================
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // User Management
        Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers');
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::post('/users/{id}/update', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/teachers/{id}', [AdminController::class, 'deleteTeacher'])->name('teachers.delete');
        Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
        Route::post('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        
        // Kelas Management
        Route::get('/kelas', [AdminController::class, 'kelas'])->name('kelas');
        Route::get('/kelas/{id}', [AdminController::class, 'showKelas'])->name('kelas.show');
        Route::post('/kelas/{id}/update-status', [AdminController::class, 'updateStatusKelas'])->name('kelas.update-status');
        Route::delete('/kelas/{id}', [AdminController::class, 'deleteKelas'])->name('kelas.delete');
        
        // Jenis Kursus Management
        Route::get('/jenis-kursus', [AdminController::class, 'jenisKursus'])->name('jenis-kursus');
        Route::post('/jenis-kursus/create', [AdminController::class, 'createJenisKursus'])->name('jenis-kursus.create');
        Route::put('/jenis-kursus/{id}', [AdminController::class, 'updateJenisKursus'])->name('jenis-kursus.update');
        Route::delete('/jenis-kursus/{id}', [AdminController::class, 'deleteJenisKursus'])->name('jenis-kursus.delete');
        
        // Pendaftaran & Pembayaran Management
        Route::get('/pendaftaran', [AdminController::class, 'pendaftaran'])->name('pendaftaran');
        Route::get('/pendaftaran/{id}', [AdminController::class, 'showPendaftaran'])->name('pendaftaran.show');
        Route::post('/pendaftaran/{id}/update-status', [AdminController::class, 'updateStatusPembayaran'])->name('pendaftaran.update-status');
        Route::post('/pendaftaran/{id}/verifikasi', [AdminController::class, 'verifikasiPembayaran'])->name('pendaftaran.verifikasi');
        Route::post('/pendaftaran/{id}/update-nilai', [AdminController::class, 'updateNilai'])->name('pendaftaran.update-nilai');
        
        // Laporan & Export
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::get('/export/pendaftaran', [AdminController::class, 'exportPendaftaran'])->name('export.pendaftaran');
        Route::get('/export/kelas', [AdminController::class, 'exportKelas'])->name('export.kelas');
    });

// ====================
// TEACHER ROUTES - SIMPLIFIED
// ====================
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        
        // Kelas Management
        Route::get('/kelas', [TeacherController::class, 'kelas'])->name('kelas');
        Route::post('/kelas/create', [TeacherController::class, 'createKelas'])->name('kelas.create');
        Route::get('/kelas/{id}', [TeacherController::class, 'showKelas'])->name('kelas.show');
        Route::put('/kelas/{id}', [TeacherController::class, 'updateKelas'])->name('kelas.update');
        Route::delete('/kelas/{id}', [TeacherController::class, 'deleteKelas'])->name('kelas.delete');
        Route::post('/kelas/{id}/update-payment', [TeacherController::class, 'updatePaymentInfo'])->name('kelas.update-payment');
        
        // Peserta Management
        Route::get('/peserta/daftar', [TeacherController::class, 'daftarPeserta'])->name('peserta.daftar');
        Route::get('/peserta/{kelas_id}', [TeacherController::class, 'peserta'])->name('peserta');
        
        // VERIFIKASI PEMBAYARAN - SIMPLE ROUTES
        Route::post('/verifikasi-pembayaran/{id}', [TeacherController::class, 'verifikasiPembayaran'])
            ->name('pendaftaran.verifikasi');
            
        Route::get('/bukti-transfer/{id}', [TeacherController::class, 'viewBuktiTransfer'])
            ->name('pendaftaran.view-bukti');
        
        // Nilai & Kelulusan
        Route::post('/pendaftaran/{id}/update-nilai', [TeacherController::class, 'updateNilai'])
            ->name('pendaftaran.update-nilai');
            
        // Export
        Route::get('/kelas/{id}/export', [TeacherController::class, 'exportPeserta'])->name('kelas.export');
        
        // Profile & Settings
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    });

// ====================
// STUDENT ROUTES
// ====================
Route::middleware(['auth', \App\Http\Middleware\CheckRole::class . ':student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        
        // Kelas & Pendaftaran
        Route::get('/kelas', [StudentController::class, 'kelas'])->name('kelas');
        Route::get('/kelas/{id}', [StudentController::class, 'showKelas'])->name('kelas.show');
        Route::get('/daftar-kelas', [StudentController::class, 'daftarKelas'])->name('daftar-kelas');
        Route::post('/daftar/{kelas_id}', [StudentController::class, 'daftar'])->name('daftar');
        Route::get('/pendaftaran', [StudentController::class, 'pendaftaran'])->name('pendaftaran');
        Route::get('/pendaftaran/{id}', [StudentController::class, 'showPendaftaran'])->name('pendaftaran.show');
        
        // Pembayaran
        Route::post('/upload-bukti/{id}', [StudentController::class, 'uploadBuktiPembayaran'])->name('upload-bukti');
        
        // Progress & Riwayat
        Route::get('/riwayat-kelas', [StudentController::class, 'riwayatKelas'])->name('riwayat-kelas');
        
        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    });

// ====================
// SHARED PROFILE ROUTES
// ====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================
// PUBLIC ROUTES
// ====================
Route::get('/courses', function () {
    $kelas = \App\Models\Kelas::where('status', 'buka')
        ->with('jenisKursus', 'teacher')
        ->paginate(9);
    return view('public.courses', compact('kelas'));
})->name('courses');

Route::get('/course/{id}', function ($id) {
    $kelas = \App\Models\Kelas::with('jenisKursus', 'teacher')->findOrFail($id);
    return view('public.course-detail', compact('kelas'));
})->name('course.detail');

// ====================
// FALLBACK ROUTE
// ====================
Route::fallback(function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect('/');
});

require __DIR__.'/auth.php';