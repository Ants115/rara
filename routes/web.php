<?php

use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Middleware\CheckPayment;
use App\Models\Biodata;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');

// ========== AUTH (guest) ==========
Route::middleware('guest')->group(function () {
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

// ========== VERIFIKASI EMAIL ==========
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return redirect()->route('verify.form');
    })->name('verification.notice');

    Route::get('/verify-email', [AuthController::class, 'showVerifyForm'])->name('verify.form');
    Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('send.otp');
    Route::post('/verify-email', [AuthController::class, 'verify'])->name('verify.otp');
});

// ========== DASHBOARD & MAIN (auth + verified) ==========
Route::middleware(['auth', 'verified', 'web'])->group(function () {

    Route::get('/dashboard', function () {
        $settings = Setting::pluck('value', 'key')->toArray();
        $biodata  = Biodata::where('user_id', Auth::id())->first();

        return view('dashboard', compact('settings', 'biodata'));
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/myprofile', function () {
        return view('myprofile');
    })->name('myprofile');

    // ===== USER (SISWA) =====
    Route::middleware('cekRole:user')->group(function () {

        // Biodata
        Route::get('/biodata', [BiodataController::class, 'index'])->name('user.biodata');
        Route::post('/biodata', [BiodataController::class, 'store'])->name('user.biodata.store');

        // Status seleksi: bisa dilihat tanpa harus bayar dulu
        Route::get('/status', [BiodataController::class, 'checkStatus'])->name('user.status');

        // Pembayaran (boleh diakses walau belum lunas)
        Route::get('/pembayaran', [UserPaymentController::class, 'index'])->name('user.payment.index');
        Route::post('/pembayaran/metode', [UserPaymentController::class, 'storeMethod'])->name('user.payment.method');
        Route::post('/pembayaran/upload-bukti', [UserPaymentController::class, 'uploadProof'])->name('user.payment.proof');

        // Fitur yang wajib LUNAS
        Route::middleware(CheckPayment::class)->group(function () {
            Route::get('/cetak-bukti', [BiodataController::class, 'cetakBukti'])->name('user.cetak');

            Route::get('/daftar-ulang', function () {
                return view('user.daftar_ulang');
            })->name('user.daftar_ulang');
        });
    });

    // ===== ADMIN =====
    Route::prefix('admin')->middleware('cekRole:admin')->group(function () {

        // 1. Verifikasi pendaftar
        Route::get('/verifikasi', function () {
            $pendaftar = Biodata::with('user')->orderBy('created_at', 'desc')->get();
            return view('admin.verifikasi', compact('pendaftar'));
        })->name('admin.verifikasi');

        Route::post('/verifikasi/{id}', function (\Illuminate\Http\Request $request, $id) {
            $siswa = Biodata::findOrFail($id);
            $siswa->update(['status_pendaftaran' => $request->status_pendaftaran]);

            return redirect()->back()->with('success', 'Status siswa berhasil diperbarui!');
        })->name('admin.verifikasi.update');

        // 2. Kuota & waktu
        Route::get('/kuota', [AdminController::class, 'kuota'])->name('admin.kuota');
        Route::post('/kuota/waktu', [AdminController::class, 'updateWaktu'])->name('admin.kuota.waktu');
        Route::post('/kuota/jurusan', [AdminController::class, 'storeJurusan'])->name('admin.jurusan.store');
        Route::put('/kuota/jurusan/{id}', [AdminController::class, 'updateJurusan'])->name('admin.jurusan.update');

        // 3. Menu lain
        Route::get('/seleksi', fn () => view('admin.seleksi'))->name('admin.seleksi');
        Route::get('/pengumuman', fn () => view('admin.pengumuman'))->name('admin.pengumuman');
        Route::get('/laporan', fn () => view('admin.laporan'))->name('admin.laporan');

        // 4. Pembayaran
        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/pembayaran/{payment}', [AdminPaymentController::class, 'show'])->name('admin.payments.show');
        Route::post('/pembayaran/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
        Route::post('/pembayaran/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
        Route::post('/pembayaran/{payment}/cash-paid', [AdminPaymentController::class, 'cashPaid'])->name('admin.payments.cashPaid');

        Route::get('/laporan/pembayaran', [AdminPaymentController::class, 'report'])->name('admin.payments.report');
        Route::get('/laporan/pembayaran/export-pdf', [AdminPaymentController::class, 'exportPdf'])->name('admin.payments.exportPdf');
    });
});

