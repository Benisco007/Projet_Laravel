<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/catalogue', [AccueilController::class, 'catalogue'])->name('catalogue');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Connexion par matricule (étudiants ENEAM via OTP)
use App\Http\Controllers\Auth\OtpController;

Route::get('/otp/send', fn() => view('auth.otp-send'))->name('otp.send');
Route::post('/otp/send', [OtpController::class, 'sendOtp'])->name('otp.send.post');
Route::get('/otp/verify', [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');
Route::post('/otp/verify', [OtpController::class, 'verifyOtp'])->name('otp.verify.post');

require __DIR__ . '/auth.php';
require __DIR__ . '/etudiant.php';
require __DIR__ . '/validation.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/lecteur.php';
