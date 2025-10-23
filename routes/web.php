<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::get('/', [Controller::class, 'showLogin'])->name('login');
Route::post('/login', [Controller::class, 'login'])->name('login.tekan');
Route::get('/dashboard', [Controller::class, 'showDashboard'])->name('dashboard');
Route::get('/profil', [Controller::class, 'showProfil'])->name('profil');
Route::get('/profil/edit', [Controller::class, 'formEditProfil'])->name('profil.formEdit');
Route::post('/profil/edit', [Controller::class, 'editProfil'])->name('profil.edit');
Route::post('/logout', [Controller::class, 'logout'])->name('logout');
Route::get('/pengelolaan', [Controller::class, 'showPengelolaan'])->name('pengelolaan');
Route::get('/pengelolaan/tambah', [Controller::class, 'formTambahSurat'])->name('surat.formTambah');
Route::post('/pengelolaan/tambah', [Controller::class, 'tambahSurat'])->name('surat.tambah');
Route::get('/pengelolaan/edit/{id}', [Controller::class, 'formEditSurat'])->name('surat.formEdit');
Route::post('/pengelolaan/edit/{id}', [Controller::class, 'editSurat'])->name('surat.edit');
Route::delete('/pengelolaan/hapus/{id}', [Controller::class, 'hapusSurat'])->name('surat.hapus');
Route::get('/pengelolaan/lihat/{id}', [Controller::class, 'lihatSurat'])->name('surat.detail');
