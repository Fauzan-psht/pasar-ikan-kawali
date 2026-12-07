<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ProfilPasarController;
use App\Http\Controllers\Admin\StokMasukController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kasir\PelangganController as KasirPelangganController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Kasir\TransaksiController as KasirTransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\KatalogController;
use App\Http\Controllers\Public\KontakController; // TAMBAHAN: Controller Keranjang
use App\Http\Controllers\Public\RatingController;
use Illuminate\Support\Facades\Route;

// ===== ROUTE PUBLIK =====
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/profil', [HomeController::class, 'profil'])->name('public.profil');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('public.galeri');
Route::get('/ulasan', [HomeController::class, 'ulasan'])->name('public.ulasan');
Route::post('/ulasan', [RatingController::class, 'store'])->middleware('throttle:10,1')->name('public.rating.store');
Route::get('/katalog', [KatalogController::class, 'index'])->name('public.katalog');
Route::get('/katalog/{slug}', [KatalogController::class, 'detail'])->name('public.produk.detail');
Route::get('/kontak', [KontakController::class, 'index'])->name('public.kontak');

// ===== ROUTE KERANJANG (TAMBAHAN BARU) =====
Route::get('/cart', [CartController::class, 'index'])->name('public.cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('public.cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('public.cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('public.cart.remove');
Route::post('/cart/checkout/whatsapp', [CartController::class, 'checkoutViaWhatsapp'])->middleware('throttle:10,1')->name('public.cart.whatsapp.checkout');
Route::post('/cart/whatsapp/confirm', [CartController::class, 'confirmWhatsappOrder'])->name('public.cart.whatsapp.confirm');

// ===== AUTH (Breeze) =====
require __DIR__.'/auth.php';

// ===== DASHBOARD (AUTH & ROLE) =====
Route::middleware(['auth'])->group(function () {

    Route::put('/akun/profil', [ProfileController::class, 'updateDashboard'])->name('account.update');

    // Dashboard redirector (Admin & Kasir)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('role:admin')->name('admin.dashboard');
    Route::get('/kasir/dashboard', [DashboardController::class, 'index'])->middleware('role:kasir')->name('kasir.dashboard');
    Route::redirect('/admin', '/admin/dashboard')->middleware('role:admin')->name('admin.index');
    Route::redirect('/dashboard/admin', '/admin/dashboard')->middleware('role:admin')->name('dashboard.admin');

    // ===== ADMIN =====
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // Profil Pasar
        Route::get('/profil', [ProfilPasarController::class, 'index'])->name('profil.index');
        Route::put('/profil', [ProfilPasarController::class, 'update'])->name('profil.update');

        // Galeri Pasar
        Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
        Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
        Route::put('/galeri/{galeri}', [GaleriController::class, 'update'])->name('galeri.update');
        Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

        // Kategori
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        // Produk
        Route::resource('/produk', ProdukController::class);

        // Supplier
        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        // Stok Masuk
        Route::get('/stok', [StokMasukController::class, 'index'])->name('stok.index');
        Route::get('/stok/create', [StokMasukController::class, 'create'])->name('stok.create');
        Route::post('/stok', [StokMasukController::class, 'store'])->name('stok.store');
        Route::get('/stok/{stok}', [StokMasukController::class, 'show'])->name('stok.show');
        Route::get('/stok/{stok}/print', [StokMasukController::class, 'print'])->name('stok.print');

        // Semua Transaksi
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
        Route::post('/transaksi/{transaksi}/void', [TransaksiController::class, 'void'])->name('transaksi.void');

        // Pesanan online
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::put('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

        // Ulasan
        Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
        Route::put('/ulasan/{rating}/status', [UlasanController::class, 'updateStatus'])->name('ulasan.status');
        Route::delete('/ulasan/{rating}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

        // User
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::post('/user', [UserController::class, 'store'])->name('user.store');
        Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

        // Pelanggan & Log
        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log.index');
    });

    // ===== KASIR =====
    Route::middleware(['role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {

        // POS
        Route::get('/pos', [PosController::class, 'index'])->name('pos');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/struk/{transaksi}', [PosController::class, 'struk'])->name('pos.struk');
        Route::post('/pos/struk/{transaksi}/void', [PosController::class, 'void'])->name('pos.void');

        // Riwayat Transaksi Kasir
        Route::get('/transaksi', [KasirTransaksiController::class, 'index'])->name('transaksi');
        Route::get('/transaksi/{transaksi}', [KasirTransaksiController::class, 'show'])->name('transaksi.show');

        // Pelanggan Kasir
        Route::get('/pelanggan', [KasirPelangganController::class, 'index'])->name('pelanggan');
        Route::get('/pelanggan/{pelanggan}', [KasirPelangganController::class, 'show'])->name('pelanggan.show');
        Route::post('/pelanggan', [KasirPelangganController::class, 'store'])->name('pelanggan.store');
        Route::put('/pelanggan/{pelanggan}', [KasirPelangganController::class, 'update'])->name('pelanggan.update');
    });
});
