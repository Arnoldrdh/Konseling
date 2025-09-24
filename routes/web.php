<?php

use App\Models\KonselorRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\User\PageController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\User\CounselingController;
use App\Http\Controllers\Konselor\ScheduleController;
use App\Http\Controllers\User\PageKonselorController;
use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\AdminKonselorController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\KonselorRequestController;
use App\Http\Controllers\Konselor\UserController as KonselorUserController;


//
// PUBLIC ROUTES
//
Route::get('/', fn () => redirect()->route('login'));

// Auth Routes (Login/Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


// AUTHENTICATED ROUTES
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // GENERAL Dashboard (Redirect by Role)
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');


// ADMIN ROUTES
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Profil Admin
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile.show');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Manajemen User (role: user)
    Route::resource('/users', AdminUserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Manajemen Konselor (role: konselor)
    Route::resource('/konselors', AdminKonselorController::class)->only(['index']);

    // Manajemen Sesi Konseling
    Route::resource('/sessions', AdminSessionController::class)->only(['index', 'show']);

    Route::get('/konselor-request', [AdminKonselorController::class, 'listKonselorRequests'])->name('konselor-requests');
    Route::post('/konselor-request/{id}', [AdminKonselorController::class, 'changeStatus'])->name('konselor-requests.status');

    //unutk donwload berkas pendukung
    Route::get('/admin/konselor-requests/{id}/download', [AdminKonselorController::class, 'downloadBerkas'])->name('konselor-requests.download');

});


 // KONSELOR ROUTES
Route::middleware('role:konselor')->prefix('konselor')->name('konselor.')->group(function () {
        // Route::get('/dashboard', [DashboardController::class, 'konselorDashboard'])->name('dashboard');
        Route::get('/dashboard', [ScheduleController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [KonselorUserController::class, 'profile'])->name('profile.show');
        Route::get('profile/edit', [KonselorUserController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [KonselorUserController::class, 'update'])->name('profile.update');
        Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
        Route::get('/sessions/{id}', [ScheduleController::class, 'show'])->name('sessions.show');
        Route::get('/sessions', [ScheduleController::class, 'sessions'])->name('sessions'); // ✅ Tambahkan ini
        Route::post('/sessions/{id}/confirm', [ScheduleController::class, 'confirm'])->name('sessions.confirm');
        Route::post('/sessions/{id}/cancel', [ScheduleController::class, 'cancel'])->name('sessions.cancel');
        Route::get('/sessions/{id}/start', [ScheduleController::class, 'startSession'])->name('sessions.start');

        
    });


    // USER ROUTES
Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
        Route::get('/artikel', [PageController::class, 'artikel'])->name('artikel');
        Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
        Route::get('/konselor', [PageController::class, 'konselor'])->name('konselor');
        Route::get('/paket-konseling', [PageController::class, 'paketKonseling'])->name('paket-konseling');

        // Profile
        Route::get('profile', [UserController::class, 'profile'])->name('profile.show');
        Route::get('profile/edit', [UserController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [UserController::class, 'update'])->name('profile.update');

        // Menampilkan daftar konselor + pilih tanggal
        Route::get('/counseling', [CounselingController::class, 'index'])->name('counseling.index');

        // Menampilkan form setelah pilih konselor dan tanggal
        Route::get('/counseling/form', [CounselingController::class, 'form'])->name('counseling.form');

        // Endpoint AJAX untuk ambil slot waktu yang tersedia
        Route::get('/counseling/available-slots', [CounselingController::class, 'getAvailableSlots'])->name('counseling.slots');

        // Menyimpan jadwal yang diajukan user
        Route::post('/counseling', [CounselingController::class, 'store'])->name('counseling.store');

        // lihat jadwal
        Route::get('/jadwal-konseling', [CounselingController::class, 'mySchedule'])->name('jadwal-konseling');

        //edit jadwal
        Route::get('/jadwal/{id}/edit', [CounselingController::class, 'edit'])->name('counseling.edit');
        Route::put('/jadwal/{id}', [CounselingController::class, 'update'])->name('counseling.update');


        // ======================================================================================================================

        //req konselor
        Route::get('/konselor-request',[KonselorRequestController::class,'create'])->name('request.create');
        Route::post('/konselor-request',[KonselorRequestController::class,'store'])->name('request.store');

         // Daftar dan detail konselor (public untuk user)
        Route::get('/konselor', [PageKonselorController::class, 'index'])->name('counselors.index');
        Route::get('/konselor/{id}', [PageKonselorController::class, 'show'])->name('counselors.show');


    });
    

});
