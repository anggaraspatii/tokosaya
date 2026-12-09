
<?php

use App\Models\PesanWhatsapp;
use App\Services\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'fonnte.aktif' => true,
        'fonnte.token' => 'TOKEN-TEST',
        'fonnte.url' => 'https://api.fonnte.com/send',
        'fonnte.alihkan_ke' => null,
        'fonnte.batas_per_jam' => 5,
    ]);
});

test('nomor Indonesia dinormalisasi dengan benar', function () {
    $layanan = app(WhatsApp::class);

    expect($layanan->rapikanNomor('081234567890'))
        ->toBe('6281234567890')
        ->and($layanan->rapikanNomor('81234567890'))
        ->toBe('6281234567890')
        ->and($layanan->rapikanNomor('nomor-salah'))
        ->toBeNull();
});

test('pesan berhasil dicatat ketika Fonnte menerima pengiriman', function () {
    Http::fake([
        'api.fonnte.com/*' => Http::response([
            'status' => true,
            'id' => ['TEST-001'],
        ], 200),
    ]);

    $hasil = app(WhatsApp::class)->kirim(
        '081234567890',
        'Pesan pengujian',
        'uji'
    );

    expect($hasil->berhasil)->toBeTrue()
        ->and($hasil->fonnte_id)->toBe('TEST-001')
        ->and($hasil->tujuan)->toBe('6281234567890');

    Http::assertSentCount(1);
});

test('pesan gagal dicatat ketika Fonnte menolak pengiriman', function () {
    Http::fake([
        'api.fonnte.com/*' => Http::response([
            'status' => false,
            'reason' => 'Nomor tidak terdaftar',
        ], 200),
    ]);

    $hasil = app(WhatsApp::class)->kirim(
        '081234567890',
        'Pesan pengujian',
        'uji'
    );

    expect($hasil->berhasil)->toBeFalse()
        ->and($hasil->alasan)->toBe('Nomor tidak terdaftar');

    Http::assertSentCount(1);
});

test('pengiriman tidak dilakukan ketika WhatsApp dinonaktifkan', function () {
    config(['fonnte.aktif' => false]);

    Http::fake();

    $hasil = app(WhatsApp::class)->kirim(
        '081234567890',
        'Pesan pengujian',
        'uji'
    );

    expect($hasil->berhasil)->toBeFalse()
        ->and($hasil->alasan)
        ->toBe('Pengiriman WhatsApp sedang dinonaktifkan.');

    Http::assertNothingSent();
});

test('pengiriman keenam ditolak setelah lima pesan dalam satu jam', function () {
    Http::fake();

    for ($i = 1; $i <= 5; $i++) {
        PesanWhatsapp::create([
            'jenis' => 'uji',
            'tujuan' => '6281234567890',
            'isi' => "Pesan pengujian {$i}",
            'berhasil' => true,
            'fonnte_id' => "TEST-00{$i}",
        ]);
    }

    $hasil = app(WhatsApp::class)->kirim(
        '081234567890',
        'Pesan keenam',
        'uji'
    );

    expect($hasil->berhasil)->toBeFalse()
        ->and($hasil->alasan)
        ->toBe('Batas pengiriman 5 pesan per jam tercapai.');

    expect(PesanWhatsapp::count())->toBe(6);

    Http::assertNothingSent();
});


use App\Models\Pesanan;
use App\Services\Notifikasi;

test('notifikasi pembayaran yang sudah berhasil tidak dikirim dua kali', function () {
    Http::fake([
        'api.fonnte.com/*' => Http::response([
            'status' => true,
            'id' => ['TEST-DUPLIKAT'],
        ], 200),
    ]);

    $pesanan = Pesanan::create([
        'nomor_pesanan' => 'TEST-DUPLIKAT-001',
        'nama_pemesan' => 'Pelanggan Test',
        'telepon' => '081234567890',
        'alamat' => 'Alamat pengujian',
        'total_harga' => 150000,
        'kabari_whatsapp' => true,
    ]);

    $notifikasi = app(Notifikasi::class);

    $notifikasi->pembayaranLunas($pesanan);
    $notifikasi->pembayaranLunas($pesanan);

    expect(
        $pesanan->pesanWhatsapp()
            ->where('jenis', 'pembayaran_lunas')
            ->where('berhasil', true)
            ->count()
    )->toBe(1);

    Http::assertSentCount(1);
});
