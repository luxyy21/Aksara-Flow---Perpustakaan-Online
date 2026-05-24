<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [SiswaController::class, 'index'])->name('home');
Route::get('/admindashboard', fn() => view('welcome-admin'))->name('homeadmin');

// Siswa Login
Route::get('/login-siswa', fn() => view('Siswa.login_siswa'))->name('siswa.login');
Route::post('/login-proses',    [SiswaController::class, 'login'])->name('siswa.login.post');
Route::post('/register-proses', [SiswaController::class, 'register'])->name('siswa.register.post');
Route::post('/logout',          [SiswaController::class, 'logout'])->name('siswa.logout');

// Lupa Password Siswa
Route::get('/forgot-password',         fn() => view('form_password'))->name('password.request');
Route::post('/forgot-password-proses', [SiswaController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{email}',  [SiswaController::class, 'showResetForm'])->name('password.reset');
Route::post('/update-password-proses', [SiswaController::class, 'updatePassword'])->name('password.update');

// Siswa
Route::get('/siswa-dashboard',      [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
Route::get('/siswa/profil', fn() => view('Siswa.profil'))->name('siswa.profil');
Route::post('/siswa/update-profil', [SiswaController::class, 'updateProfil'])->name('siswa.update.profil');

Route::get('/katalog-buku',               [SiswaController::class, 'katalog'])->name('siswa.katalog');
Route::get('/buku/detail/{id}',           [SiswaController::class, 'showDetailBuku'])->name('buku.detail');
Route::get('/siswa/buku/{id}',            [SiswaController::class, 'showDetailBuku'])->name('siswa.buku.detail');

Route::get('/pengembalian-buku',                [SiswaController::class, 'pengembalian'])->name('siswa.pengembalian');
Route::get('/riwayat-peminjaman',               [SiswaController::class, 'riwayat'])->name('siswa.riwayat');
Route::get('/denda-siswa',                      [SiswaController::class, 'denda'])->name('siswa.denda');
Route::get('/siswa/pinjam/{id}',                [SiswaController::class, 'pinjamBuku'])->name('siswa.peminjaman.create');
Route::post('/siswa/buku/{id}/rate',            [SiswaController::class, 'rateBuku'])->name('siswa.buku.rate');
Route::post('/siswa/buku/{id}/pinjam',          [SiswaController::class, 'pinjamBuku'])->name('siswa.buku.pinjam');
Route::post('/siswa/peminjaman/{id}/kembali',   [SiswaController::class, 'kembalikanBuku'])->name('siswa.peminjaman.kembali');
Route::post('/siswa/denda/bayar',               [SiswaController::class, 'bayarDenda'])->name('siswa.denda.bayar');

// Admin

// Login Admin
Route::get('/login-admin',         [AdminController::class, 'index'])->name('admin.login');
Route::post('/admin/login-proses', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/register',     [AdminController::class, 'register'])->name('admin.register.post');
Route::post('/admin/logout',       [AdminController::class, 'logout'])->name('admin.logout');

// Profil & Password Admin
Route::post('/admin/profil/update',         [AdminController::class, 'updateProfil'])->name('admin.profil.update');
Route::post('/admin/password/email',        [AdminController::class, 'sendResetLink'])->name('admin.password.email');
Route::get('/admin/password/reset/{email}', [AdminController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/password/update',       [AdminController::class, 'updatePassword'])->name('admin.password.update');

// Dashboard Admin
Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Kelola Buku
Route::get('/admin/kelola-buku',        [AdminController::class, 'kelolaBuku'])->name('admin.buku.index');
Route::post('/admin/tambah-buku',       [AdminController::class, 'tambahbuku'])->name('admin.buku.store');
Route::put('/admin/update-buku/{id}',   [AdminController::class, 'updateBuku'])->name('admin.buku.update');
Route::delete('/admin/hapus-buku/{id}', [AdminController::class, 'hapusBuku'])->name('admin.buku.delete');

// Kelola Siswa
Route::get('/admin/kelola-siswa',               [AdminController::class, 'kelolaSiswa'])->name('admin.siswa.index');
Route::post('/admin/siswa/tambah',       [AdminController::class, 'tambahSiswa'])->name('admin.siswa.store');
Route::put('/admin/siswa/update/{id}',   [AdminController::class, 'updateSiswa'])->name('admin.siswa.update');
Route::delete('/admin/siswa/hapus/{id}', [AdminController::class, 'hapusSiswa'])->name('admin.siswa.delete');

// Kelola Peminjaman
Route::get('/admin/kelola-peminjaman',         [AdminController::class, 'tampilkanPeminjaman'])->name('admin.peminjaman.tampil');
Route::post('/admin/simpan-peminjaman-manual', [AdminController::class, 'catatPeminjamanBaru'])->name('admin.peminjaman.simpan');
Route::post('/admin/proses-pengembalian/{id}', [AdminController::class, 'konfirmasiBukuKembali'])->name('admin.peminjaman.kembali');

// Laporan
Route::get('/admin/laporan/download', [AdminController::class, 'unduhLaporanPDF'])->name('admin.laporan.download');

// Kelola Denda
Route::get('/admin/kelola-denda',                [AdminController::class, 'kelolaDenda'])->name('admin.denda.index');
Route::post('/admin/denda/lunas/{id}',    [AdminController::class, 'tandaiLunas'])->name('admin.denda.lunas');
Route::patch('/admin/denda/{id}/lunas', [AdminController::class, 'tandaiLunas'])->name('admin.denda.lunas');
Route::get('/admin/denda/laporan/download', [AdminController::class, 'unduhLaporanDendaPDF'])->name('admin.denda.laporan');
Route::post('/admin/denda/ingatkan/{id}', [AdminController::class, 'ingatkanDenda'])->name('admin.denda.ingatkan');

// Kelola Komentar
Route::post('/siswa/buku/{id}/komentar',        [SiswaController::class, 'simpanKomentar'])->name('siswa.buku.komentar');
Route::delete('/siswa/komentar/{id}/hapus',     [SiswaController::class, 'hapusKomentar'])->name('siswa.komentar.hapus');

