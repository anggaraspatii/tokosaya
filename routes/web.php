<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController as ProdukPublikController;
use App\Http\Controllers\BackOffice\DashboardController;
use App\Http\Controllers\BackOffice\KategoriController;
use App\Http\Controllers\BackOffice\ProdukController as ProdukAdminController;
use App\Http\Controllers\BahasaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\BackOffice\PesananController;
use App\Http\Controllers\BackOffice\AgendaController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\BackOffice\PesanEmailController;
use App\Http\Controllers\BackOffice\PesanWhatsappController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\KontakController;

Route::get('/', function () {
    $produk = Produk::with('kategori')
        ->where('status', true)
        ->latest()
        ->get();

    return view('user_front.home', compact('produk'));
})->name('home');

Route::get('/admin', function () {
    return view('back_office.dashboard');
});

Route::get('/kontak', [KontakController::class, 'index'])
    ->name('kontak');

Route::get('/bahasa/{bahasa}', [BahasaController::class, 'ubah'])
    ->name('bahasa.ubah');


// Katalog publik
Route::get('/produk', [ProdukPublikController::class, 'index'])
    ->name('produk.index');


 // Keranjang belanja
Route::get('/keranjang', [KeranjangController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])
    ->name('keranjang.tambah');

Route::patch('/keranjang/{produkId}', [KeranjangController::class, 'update'])
    ->name('keranjang.update');

Route::delete('/keranjang/{produkId}', [KeranjangController::class, 'hapus'])
    ->name('keranjang.hapus');

 // Checkout
 // RajaOngkir
Route::get('/ongkir/provinsi/{provinsi}/kota', [OngkirController::class, 'kota'])
    ->name('ongkir.kota');

Route::get('/ongkir/kota/{kota}/kecamatan', [OngkirController::class, 'kecamatan'])
    ->name('ongkir.kecamatan');

Route::post('/ongkir/hitung', [OngkirController::class, 'hitung'])
    ->name('ongkir.hitung');

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

Route::get('/checkout/sukses', [CheckoutController::class, 'sukses'])
    ->name('checkout.sukses');

Route::delete('/keranjang', [KeranjangController::class, 'kosongkan'])
    ->name('keranjang.kosongkan');

Route::get('/produk/{slug}', [ProdukPublikController::class, 'show'])
    ->name('produk.show');

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Back Office
Route::middleware('pastikan.admin')
    ->prefix('back-office')
    ->name('back-office.')
    ->group(function () {
        Route::resource('produk', ProdukAdminController::class);
        Route::get('/pengaturan-toko', [
    \App\Http\Controllers\BackOffice\PengaturanTokoController::class,
    'edit'
])->name('pengaturan-toko.edit');

Route::put('/pengaturan-toko', [
    \App\Http\Controllers\BackOffice\PengaturanTokoController::class,
    'update'
])->name('pengaturan-toko.update');

        Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('pesanan.index');
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])
    ->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])
    ->name('pesanan.store');
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])
    ->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
    ->name('pesanan.update-status');
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/agenda/data', [AgendaController::class, 'data'])
        ->name('agenda.data');
        Route::post('/agenda', [AgendaController::class, 'store'])
    ->name('agenda.store');
    Route::put('/agenda/{agenda}', [AgendaController::class, 'update'])
    ->name('agenda.update');
    Route::delete('/agenda/{agenda}', [AgendaController::class, 'destroy'])
    ->name('agenda.destroy');
    Route::patch('/agenda/{agenda}/geser', [AgendaController::class, 'geser'])
    ->name('agenda.geser');

        Route::get('/back-office-produk', function () {
            return view('back_office.produk.index');
        })->name('back-office-produk');

        // Riwayat dan pengiriman ulang email
Route::get('/email', [PesanEmailController::class, 'index'])
    ->name('email.index');

Route::post('/email/{email}/kirim-ulang', [PesanEmailController::class, 'kirimUlang'])
    ->name('email.kirim_ulang');

// Riwayat dan pengiriman ulang WhatsApp
Route::get('/whatsapp', [PesanWhatsappController::class, 'index'])
    ->name('whatsapp.index');

Route::post('/whatsapp/{pesan}/kirim-ulang', [PesanWhatsappController::class, 'kirimUlang'])
    ->name('whatsapp.kirim_ulang');

Route::post('/whatsapp/kirim-uji', [PesanWhatsappController::class, 'kirimUji'])
    ->name('whatsapp.kirim_uji');
        Route::resource('kategori', KategoriController::class);
        Route::resource('produk', ProdukAdminController::class);
    });

    // Notifikasi pembayaran dari Midtrans
Route::post('/midtrans/notifikasi', [
    MidtransWebhookController::class,
    'handle'
])->name('midtrans.notifikasi');

// Pembayaran Midtrans
Route::get('/pesanan/{id}/pembayaran', [MidtransController::class, 'show'])
    ->name('pembayaran.show');

Route::post('/pesanan/{id}/bayar', [MidtransController::class, 'bayar'])
    ->name('pembayaran.bayar');
