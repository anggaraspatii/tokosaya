<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\PesanWhatsapp;
use App\Mail\PesananDiterima;
use App\Mail\PembayaranLunas;
use App\Mail\PesananDikirim;

class Notifikasi
{
    public function __construct(
        protected WhatsApp $whatsapp
    ) {}

    public function pesananDibuat(Pesanan $pesanan): void
    {
        $isi = "Halo {$pesanan->nama_pemesan},\n\n"
            . "Pesanan Anda berhasil dibuat.\n"
            . "Nomor pesanan: {$pesanan->nomor_pesanan}\n"
            . "Total pembayaran: " . $this->rupiah($pesanan->total_harga) . "\n\n"
            . "Silakan lanjutkan pembayaran melalui halaman checkout.\n"
            . "Terima kasih telah berbelanja!";

        $this->whatsappSekali($pesanan, 'pesanan_dibuat', $isi);
        $this->emailSekali(
        $pesanan,
        'pesanan_dibuat',
        new PesananDiterima($pesanan)
        );
    }

    public function pembayaranLunas(Pesanan $pesanan): void
    {
        $isi = "Halo {$pesanan->nama_pemesan},\n\n"
            . "Pembayaran pesanan Anda telah berhasil diterima.\n"
            . "Nomor pesanan: {$pesanan->nomor_pesanan}\n"
            . "Total pembayaran: " . $this->rupiah($pesanan->total_harga) . "\n\n"
            . "Terima kasih atas pembayaran Anda!";

        $this->whatsappSekali($pesanan, 'pembayaran_lunas', $isi);
        $this->emailSekali(
        $pesanan,
        'pembayaran_lunas',
        new PembayaranLunas($pesanan)
        );
    }

    public function pesananDikirim(Pesanan $pesanan): void
    {
        $isi = "Halo {$pesanan->nama_pemesan},\n\n"
            . "Pesanan Anda sedang dikirim.\n"
            . "Nomor pesanan: {$pesanan->nomor_pesanan}\n"
            . "Kurir: {$pesanan->kurir}\n"
            . "Layanan: {$pesanan->layanan_kurir}\n"
            . "Estimasi pengiriman: {$pesanan->estimasi_kirim}\n\n"
            . "Terima kasih telah berbelanja!";

        $this->whatsappSekali($pesanan, 'pesanan_dikirim', $isi);
        $this->emailSekali(
        $pesanan,
        'pesanan_dikirim',
        new PesananDikirim($pesanan)
);
    }

    protected function whatsappSekali(
        Pesanan $pesanan,
        string $jenis,
        string $isi
    ): void {
        if (!$pesanan->kabari_whatsapp) {
            return;
        }

        $sudahBerhasil = $pesanan->pesanWhatsapp()
            ->where('jenis', $jenis)
            ->where('berhasil', true)
            ->exists();

        if ($sudahBerhasil) {
            return;
        }

        $this->whatsapp->kirim(
            $pesanan->telepon,
            $isi,
            $jenis,
            $pesanan
        );
    }

    protected function emailSekali(
    Pesanan $pesanan,
    string $jenis,
    \Illuminate\Mail\Mailable $surat
): void {
    if (!$pesanan->email) {
        return;
    }

    $sudahBerhasil = $pesanan->pesanEmail()
        ->where('jenis', $jenis)
        ->where('berhasil', true)
        ->exists();

    if ($sudahBerhasil) {
        return;
    }

    Email::kirim(
        $pesanan->email,
        $surat,
        $jenis,
        $pesanan
    );
}

    protected function rupiah($jumlah): string
    {
        return 'Rp' . number_format((float) $jumlah, 0, ',', '.');
    }
}
