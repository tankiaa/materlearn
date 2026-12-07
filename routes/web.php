<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriMateriController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Models\KategoriMateri;
use App\Models\MataPelajaran;
use App\Models\Materi;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        $jumlahMapel = MataPelajaran::count();
        $jumlahKategori = KategoriMateri::count();
        $jumlahMateri = Materi::count();

        $materiPerMapel = MataPelajaran::withCount('materi')->get();
        $labelsMapel = $materiPerMapel->pluck('nama_mapel');
        $dataMateriMapel = $materiPerMapel->pluck('materi_count');

        $materiPerKategori = KategoriMateri::withCount('materi')->get();
        $labelsKategori = $materiPerKategori->pluck('nama_kategori');
        $dataMateriKategori = $materiPerKategori->pluck('materi_count');

        $materiTerbaru = Materi::with(['mataPelajaran', 'kategoriMateri'])
            ->latest('tanggal_upload')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'jumlahMapel', 'jumlahKategori', 'jumlahMateri',
            'labelsMapel', 'dataMateriMapel',
            'labelsKategori', 'dataMateriKategori',
            'materiTerbaru'
        ));
    })->name('dashboard');

    Route::resource('mapel', MataPelajaranController::class)->except(['show']);
    Route::resource('kategori', KategoriMateriController::class)->except(['show']);

    Route::get('/materi/cetak-pdf', [MateriController::class, 'cetakPdf'])->name('materi.cetakPdf');
    Route::get('/materi/{id}/download', [MateriController::class, 'download'])->name('materi.download');
    Route::get('/storage/materi/{filename}', function ($filename) {
    $path = storage_path('app/public/materi/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});
    Route::resource('materi', MateriController::class);
});