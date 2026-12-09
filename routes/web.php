<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\KasirController;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Kafeina Atelier POS
|--------------------------------------------------------------------------
*/

// 1. Beranda Katalog Publik
Route::get('/', function () {
    $kategori = Kategori::withCount(['produk' => function ($query) {
        $query->where('status', 'aktif');
    }])->get();

    $produk = Produk::with('kategori')
        ->where('status', 'aktif')
        ->orderBy('kategori_id')
        ->orderBy('id')
        ->get();

    return view('home', compact('kategori', 'produk'));
})->name('beranda');

// 2. Portal Autentikasi KASIR (Akses dari Beranda, Wajib Tamu / Belum Login)
Route::middleware(['guest', 'cegah.cache'])->controller(AutentikasiController::class)->group(function () {
    Route::get('/masuk', 'tampilkanFormMasuk')->name('login')->defaults('peran', 'kasir');
    Route::post('/masuk', 'prosesMasuk')->name('login.proses')->defaults('peran', 'kasir');

    Route::get('/daftar', 'tampilkanFormDaftar')->name('daftar')->defaults('peran', 'kasir');
    Route::post('/daftar', 'prosesDaftar')->name('daftar.proses')->defaults('peran', 'kasir');

    Route::get('/lupa-sandi', 'tampilkanFormLupaSandi')->name('lupa-sandi')->defaults('peran', 'kasir');
    Route::post('/lupa-sandi', 'prosesLupaSandi')->name('lupa-sandi.proses')->defaults('peran', 'kasir');
});

// 3. Portal Autentikasi ADMIN (/admin/login, Wajib Tamu / Belum Login)
Route::middleware(['guest', 'cegah.cache'])->prefix('admin')->name('admin.')->controller(AutentikasiController::class)->group(function () {
    Route::get('/login', 'tampilkanFormMasuk')->name('login')->defaults('peran', 'admin');
    Route::post('/login', 'prosesMasuk')->name('login.proses')->defaults('peran', 'admin');

    Route::get('/daftar', 'tampilkanFormDaftar')->name('daftar')->defaults('peran', 'admin');
    Route::post('/daftar', 'prosesDaftar')->name('daftar.proses')->defaults('peran', 'admin');

    Route::get('/lupa-sandi', 'tampilkanFormLupaSandi')->name('lupa-sandi')->defaults('peran', 'admin');
    Route::post('/lupa-sandi', 'prosesLupaSandi')->name('lupa-sandi.proses')->defaults('peran', 'admin');
});

// 4. Keluar Sesi (Logout)
Route::post('/keluar', [AutentikasiController::class, 'keluar'])
    ->name('logout')
    ->middleware('auth');

// 5. Panel Dasbor Administrator (Middleware Peran: admin)
Route::middleware(['auth', 'peran:admin', 'cegah.cache'])->prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/dasbor', 'dasbor')->name('dasbor');

    // Kategori Menu
    Route::get('/kategori', 'kategori')->name('kategori');
    Route::post('/kategori', 'simpanKategori')->name('kategori.simpan');
    Route::put('/kategori/{kategori}', 'perbaruiKategori')->name('kategori.perbarui');
    Route::delete('/kategori/{kategori}', 'hapusKategori')->name('kategori.hapus');

    // Produk & Penyesuaian Stok
    Route::get('/produk', 'produk')->name('produk');
    Route::post('/produk', 'simpanProduk')->name('produk.simpan');
    Route::put('/produk/{produk}', 'perbaruiProduk')->name('produk.perbarui');
    Route::post('/produk/{produk}/stok', 'sesuaikanStok')->name('produk.stok');
    Route::delete('/produk/{produk}', 'hapusProduk')->name('produk.hapus');

    // Laporan Penjualan, Ekspor & Cetak Invoice
    Route::get('/penjualan', 'penjualan')->name('penjualan');
    Route::get('/penjualan/cetak-pdf', 'cetakLaporanPdf')->name('penjualan.pdf');
    Route::get('/penjualan/cetak-excel', 'cetakLaporanExcel')->name('penjualan.excel');
    Route::get('/penjualan/{penjualan}', 'detailPenjualan')->name('penjualan.detail');
    Route::get('/penjualan/{penjualan}/invoice', 'cetakInvoice')->name('penjualan.invoice');

    // Riwayat Stok
    Route::get('/riwayat-stok', 'riwayatStok')->name('riwayat-stok');

    // Pengguna Staf
    Route::get('/pengguna', 'pengguna')->name('pengguna');
    Route::post('/pengguna', 'simpanPengguna')->name('pengguna.simpan');
    Route::delete('/pengguna/{pengguna}', 'hapusPengguna')->name('pengguna.hapus');
});

// 6. Terminal Dasbor Kasir POS (Middleware Peran: kasir)
Route::middleware(['auth', 'peran:kasir', 'cegah.cache'])->prefix('kasir')->name('kasir.')->controller(KasirController::class)->group(function () {
    Route::get('/dasbor', 'dasbor')->name('dasbor');
    Route::post('/transaksi', 'prosesTransaksi')->name('transaksi');
    Route::get('/transaksi/{penjualan}', 'detail')->name('detail');
    Route::get('/transaksi/{penjualan}/struk', 'struk')->name('struk');
    Route::get('/riwayat', 'riwayat')->name('riwayat');
    Route::get('/profil', 'profil')->name('profil');
    Route::put('/profil', 'perbaruiProfil')->name('profil.perbarui');
    Route::put('/profil/sandi', 'perbaruiKataSandi')->name('profil.sandi');
});
