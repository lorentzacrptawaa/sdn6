<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminSiswaController;
use App\Http\Controllers\AdminGuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AdminJadwalController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AdminPendaftaranController;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\HasilSeleksiController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Admin\AdminGaleryController;
use App\Http\Controllers\Admin\AdminBeritaController;

// ==========================
// HALAMAN PUBLIK
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar siswa (publik)
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');

// Daftar guru (publik)
Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');

// Jadwal Pelajaran (publik)
Route::get('/jadwal-pelajaran', [JadwalController::class, 'index'])->name('jadwal.index');

// ==========================
// PENDAFTARAN (Publik)
// ==========================
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/pendaftaran/{id}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
Route::put('/pendaftaran/{id}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
Route::delete('/pendaftaran/{id}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

// ==========================
// HASIL SELEKSI (Publik) - cek status kelulusan
// ==========================
Route::get('/hasil-seleksi', [HasilSeleksiController::class, 'index'])->name('hasil-seleksi.index');
Route::post('/hasil-seleksi/cek', [HasilSeleksiController::class, 'cek'])->name('hasil-seleksi.cek');

// ==========================
// LOGIN ADMIN
// ==========================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ==========================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==========================
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/', function () {

    $jumlahSiswaTotal = Siswa::count();

    $jumlahSiswaLaki = Siswa::where('gender', 'L')->count();
    $jumlahSiswaPerempuan = Siswa::where('gender', 'P')->count();
    $jumlahGuru = Guru::count();

    $dataKelas = Siswa::select('kelas', DB::raw('count(*) as total'))
        ->groupBy('kelas')
        ->orderBy('kelas')
        ->get();

    $labelKelas = $dataKelas->pluck('kelas');
    $jumlahPerKelas = $dataKelas->pluck('total');
    $jumlahPendaftarBaru = \App\Models\Pendaftaran::whereNull('skor_akhir')->count();

    // === Hasil seleksi SAW ===
    $hasilSaw = \App\Models\Pendaftaran::select('status', DB::raw('count(*) as total'))
        ->whereNotNull('status')
        ->groupBy('status')
        ->pluck('total', 'status');

    $labelHasilSaw = $hasilSaw->keys();
    $dataHasilSaw = $hasilSaw->values();
    $jumlahHasilSaw = $hasilSaw;

    return view('admin.dashboard', compact(
        'jumlahSiswaTotal',
        'jumlahSiswaLaki',
        'jumlahSiswaPerempuan',
        'jumlahGuru',
        'labelKelas',
        'jumlahPerKelas',
        'jumlahPendaftarBaru',
        'labelHasilSaw',
        'dataHasilSaw',
        'jumlahHasilSaw'
    ));

    })->name('dashboard');

    // CRUD DATA GURU
    Route::get('/guru', [AdminGuruController::class, 'index'])->name('guru.index');
    Route::get('/guru/create', [AdminGuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [AdminGuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{id}/edit', [AdminGuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{id}', [AdminGuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{id}', [AdminGuruController::class, 'destroy'])->name('guru.destroy');

    // CRUD DATA SISWA
    Route::get('/siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/create', [AdminSiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [AdminSiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [AdminSiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [AdminSiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [AdminSiswaController::class, 'destroy'])->name('siswa.destroy');

    // CRUD JADWAL
    Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [AdminJadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [AdminJadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id}/edit', [AdminJadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{id}', [AdminJadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [AdminJadwalController::class, 'destroy'])->name('jadwal.destroy');

    // DATA PENDAFTARAN (ADMIN)
    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{id}/detail', [AdminPendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::delete('/pendaftaran/{id}', [AdminPendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

    // CRUD GALERY
    Route::resource('galery', AdminGaleryController::class);

    // CRUD BERITA
    Route::resource('berita', AdminBeritaController::class)
    ->parameters([
        'berita' => 'berita'
    ]);

    // SAW
    Route::get('/saw', [SAWController::class, 'index'])->name('saw.index');
    Route::post('/saw/proses', [SAWController::class, 'proses'])->name('saw.proses');



});