<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Tambahan untuk Auth
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\AdminController;
use App\Models\Biodata;
use App\Models\Setting; // Tambahan untuk mengambil pengaturan waktu

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');

// --- AUTH ROUTES ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register'); 
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/auth/{provider}', [AuthController::class, 'redirect'])->name('sso.redirect');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'callback'])->name('sso.callback');
    Route::get('/forgot-password', [AuthController::class, 'showRequestForm'])->name('forgot_password.email_form');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('forgot_password.send_link');
    Route::get('/password-reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password-reset', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', function () { return redirect()->route('verify.form'); })->name('verification.notice');
    Route::get('/verify-email', [AuthController::class, 'showVerifyForm'])->name('verify.form');
    Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('send.otp');
    Route::post('/verify-email', [AuthController::class, 'verify'])->name('verify.otp');
});

// --- MAIN DASHBOARD ROUTES (User & Admin) ---
Route::middleware(['auth', 'verified', 'web'])->group(function () { 
    
    // UPDATE PENTING: Dashboard sekarang mengirim data settings & biodata
    Route::get('/dashboard', function () {
        // Ambil Pengaturan Waktu (untuk info pendaftaran buka/tutup di dashboard)
        $settings = Setting::pluck('value', 'key')->toArray();
        
        // Ambil Status User (untuk menampilkan status verifikasi di dashboard)
        $biodata = Biodata::where('user_id', Auth::id())->first();
        
        return view('dashboard', compact('settings', 'biodata'));
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/myprofile', function () { return view('myprofile'); })->name('myprofile');

    // ===========================
    // USER ROUTES (Siswa)
    // ===========================
    Route::middleware(['cekRole:user'])->group(function () {
        Route::get('/biodata',  [BiodataController::class, 'index'])->name('user.biodata');
        Route::post('/biodata', [BiodataController::class, 'store'])->name('user.biodata.store'); 
        
        // Route upload dokumen dihapus/dikomentari karena sudah gabung di biodata
        // Route::get('/dokumen', function () { return view('user.dokumen'); })->name('user.dokumen');
        
        Route::get('/status', [BiodataController::class, 'checkStatus'])->name('user.status');
        Route::get('/cetak-bukti', [BiodataController::class, 'cetakBukti'])->name('user.cetak');
        Route::get('/daftar-ulang', function () { return view('user.daftar_ulang'); })->name('user.daftar_ulang');
    });

    // ===========================
    // ADMIN ROUTES
    // ===========================
    Route::prefix('admin')->middleware(['cekRole:admin'])->group(function () {
        
        // 1. Verifikasi
        Route::get('/verifikasi', function () { 
            $pendaftar = Biodata::with('user')->orderBy('created_at', 'desc')->get();
            return view('admin.verifikasi', compact('pendaftar')); 
        })->name('admin.verifikasi');

        Route::post('/verifikasi/{id}', function (\Illuminate\Http\Request $request, $id) {
            $siswa = Biodata::findOrFail($id);
            $siswa->update(['status_pendaftaran' => $request->status_pendaftaran]);
            return redirect()->back()->with('success', 'Status siswa berhasil diperbarui!');
        })->name('admin.verifikasi.update');

        // 2. Manajemen Kuota & Waktu (Controller Baru)
        Route::get('/kuota', [AdminController::class, 'kuota'])->name('admin.kuota');
        Route::post('/kuota/waktu', [AdminController::class, 'updateWaktu'])->name('admin.kuota.waktu');
        Route::post('/kuota/jurusan', [AdminController::class, 'storeJurusan'])->name('admin.jurusan.store');
        Route::put('/kuota/jurusan/{id}', [AdminController::class, 'updateJurusan'])->name('admin.jurusan.update');

        // 3. Menu Lainnya
        Route::get('/seleksi', function () { return view('admin.seleksi'); })->name('admin.seleksi');
        Route::get('/pengumuman', function () { return view('admin.pengumuman'); })->name('admin.pengumuman');
        Route::get('/laporan', function () { return view('admin.laporan'); })->name('admin.laporan');
    });
});