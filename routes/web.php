<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\DosenController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Route untuk mengakses file dengan permission check
    Route::get('/file/{path}', function ($path) {
        $filePath = storage_path('app/public/' . $path);
        
        if (!file_exists($filePath)) {
            abort(404);
        }
        
        // Check if user has permission to access this file
        $user = auth()->user();
        if (!$user || !in_array($user->role, ['admin', 'pembimbing', 'mahasiswa'])) {
            abort(403);
        }
        
        return response()->file($filePath);
    })->where('path', '.*')->name('file.show');
    
    // Route untuk download file dengan nama custom
    Route::get('/download/{path}', function ($path, Request $request) {
        $filePath = storage_path('app/public/' . $path);
        
        if (!file_exists($filePath)) {
            abort(404);
        }
        
        // Check if user has permission to access this file
        $user = auth()->user();
        if (!$user || !in_array($user->role, ['admin', 'pembimbing', 'mahasiswa'])) {
            abort(403);
        }
        
        $fileName = $request->get('name', basename($filePath));
        
        return response()->download($filePath, $fileName);
    })->where('path', '.*')->name('file.download');
    
    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile/edit', [MahasiswaController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profile/update', [MahasiswaController::class, 'profileUpdate'])->name('profile.update');
        Route::get('/register', [MahasiswaController::class, 'register'])->name('register');
        Route::post('/register', [MahasiswaController::class, 'registerStore'])->name('register.store');
        Route::get('/check-notifications', [MahasiswaController::class, 'checkNotifications'])->name('check.notifications');
        Route::get('/upload', [MahasiswaController::class, 'upload'])->name('upload');
        Route::post('/upload', [MahasiswaController::class, 'uploadStore'])->name('upload.store');
        Route::get('/status', [MahasiswaController::class, 'status'])->name('status');
        Route::get('/bukti/{id}', [MahasiswaController::class, 'bukti'])->name('bukti');
        Route::post('/daftar-ulang/{jenis}', [MahasiswaController::class, 'daftarUlang'])->name('daftar.ulang');
        Route::post('/mark-notifications-read', [MahasiswaController::class, 'markNotificationsAsRead'])->name('notifications.mark.read');
    });
    
    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
        Route::get('/detail/{id}', [DosenController::class, 'detailMahasiswa'])->name('detail');
        Route::post('/document/{id}/update', [DosenController::class, 'updateDocumentStatus'])->name('document.update');
        Route::post('/registration/{id}/approve', [DosenController::class, 'approveRegistration'])->name('registration.approve');
        Route::get('/profile/edit', [DosenController::class, 'profileEdit'])->name('profile.edit');
        Route::put('/profile/update', [DosenController::class, 'profileUpdate'])->name('profile.update');
        Route::post('/jadwal/create/{id}', [DosenController::class, 'createJadwal'])->name('jadwal.create');
        Route::get('/jadwal', [DosenController::class, 'jadwalRuangan'])->name('jadwal');
        Route::post('/notifications/mark-read', [DosenController::class, 'markNotificationsAsRead'])->name('notifications.mark.read');
    });
    
    Route::prefix('pembimbing')->name('pembimbing.')->group(function () {
        Route::get('/dashboard', [PembimbingController::class, 'dashboard'])->name('dashboard');
        Route::post('/send-message', [PembimbingController::class, 'sendMessage'])->name('send.message');
    });
    
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile/edit', [AdminController::class, 'profileEdit'])->name('profile.edit');
        Route::post('/profile/update', [AdminController::class, 'profileUpdate'])->name('profile.update');
        Route::get('/mahasiswa', [AdminController::class, 'mahasiswa'])->name('mahasiswa');
        Route::get('/verifikasi', [AdminController::class, 'verifikasi'])->name('verifikasi');
        Route::post('/verifikasi/{id}', [AdminController::class, 'verifikasiUpdate'])->name('verifikasi.update');
        Route::get('/review-dokumen', [AdminController::class, 'reviewDokumen'])->name('review.dokumen');
        Route::post('/document/{id}/update', [AdminController::class, 'updateDocumentStatus'])->name('document.update');
        Route::get('/detail-dokumen/{id}', [AdminController::class, 'detailDokumen'])->name('detail.dokumen');
        Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
        Route::get('/jadwal/create/{id}', [AdminController::class, 'jadwalCreate'])->name('jadwal.create');
        Route::post('/jadwal/store/{id}', [AdminController::class, 'jadwalStore'])->name('jadwal.store');
        Route::post('/notifications/mark-read', [AdminController::class, 'markNotificationsAsRead'])->name('notifications.mark.read');
        Route::post('/create-user', [AdminController::class, 'createUser'])->name('create.user');
        Route::delete('/delete-user/{id}', [AdminController::class, 'deleteUser'])->name('delete.user');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    });
});
