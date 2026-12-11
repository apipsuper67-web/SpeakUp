<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AudioStreamController;
use App\Http\Controllers\BuktiVipController;

// Landing Page Publik
Route::get('/', \App\Livewire\Landing::class)->name('landing');

// Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');
    Route::get('/register', \App\Livewire\Auth\Register::class)->name('register');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Route streaming audio privat (terotorisasi pemilik/mentor)
Route::get('/audio-stream/{latihan}', [AudioStreamController::class, 'show'])
    ->name('audio.stream')
    ->middleware('auth');

// Route bukti pembayaran VIP privat (terotorisasi peserta/mentor)
Route::get('/bukti-vip/{sesiVip}', [BuktiVipController::class, 'show'])
    ->name('vip.bukti')
    ->middleware('auth');

// Role Peserta Routes
Route::middleware(['auth', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/beranda', \App\Livewire\Peserta\Beranda::class)->name('beranda');
    Route::get('/daftar-mentor', \App\Livewire\Peserta\DaftarMentor::class)->name('daftar-mentor');
    Route::get('/mentor/{id}', \App\Livewire\Peserta\DetailMentor::class)->name('detail-mentor');
    Route::get('/mentor-saya', \App\Livewire\Peserta\MentorSaya::class)->name('mentor-saya');
    Route::get('/beri-ulasan/{id}', \App\Livewire\Peserta\BeriUlasan::class)->name('beri-ulasan');
    Route::get('/materi', \App\Livewire\Peserta\DaftarMateri::class)->name('daftar-materi');
    Route::get('/latihan/{id}', \App\Livewire\Peserta\Latihan::class)->name('latihan');
    Route::get('/hasil-latihan/{id}', \App\Livewire\Peserta\HasilLatihan::class)->name('hasil-latihan');
    Route::get('/riwayat', \App\Livewire\Peserta\Riwayat::class)->name('riwayat');
    Route::get('/progres', \App\Livewire\Peserta\Progres::class)->name('progres');
    Route::get('/profil', \App\Livewire\Peserta\Profil::class)->name('profil');
    Route::get('/sertifikat/{pengajuan}', \App\Livewire\Peserta\Sertifikat::class)->name('sertifikat');
});

// Role Mentor Routes
Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Mentor\Dashboard::class)->name('dashboard');
    Route::get('/profil', \App\Livewire\Mentor\Profil::class)->name('profil');
    Route::get('/pengajuan-masuk', \App\Livewire\Mentor\PengajuanMasuk::class)->name('pengajuan-masuk');
    Route::get('/murid-aktif', \App\Livewire\Mentor\MuridAktif::class)->name('murid-aktif');
    Route::get('/kelola-materi', \App\Livewire\Mentor\KelolaMateri::class)->name('kelola-materi');
    Route::get('/kelola-vip', \App\Livewire\Mentor\KelolaVip::class)->name('kelola-vip');
    Route::get('/latihan/{id}', \App\Livewire\Mentor\DetailLatihan::class)->name('detail-latihan');
});
