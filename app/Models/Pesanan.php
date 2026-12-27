<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Pesanan extends Model
{
    protected $fillable = [
        'nomor_pesanan',
        'nama_pemesan',
        'telepon',
        'email',
        'alamat',
        'catatan',
        'total_harga',
        'status',
        'kabari_whatsapp',

        // Pembayaran Midtrans
        'status_bayar',
        'midtrans_order_id',
        'midtrans_redirect_url',
        'batas_bayar',
        'metode_bayar',
        'dibayar_pada',

        'stok_dikembalikan',

        // Pengiriman RajaOngkir
        'provinsi',
        'kota',
        'kode_pos',
        'kecamatan',
        'kecamatan_id',
        'kurir',
        'layanan_kurir',
        'estimasi_kirim',
        'berat_total',
        'ongkir',
    ];

    protected $casts = [
        'batas_bayar'       => 'datetime',
        'dibayar_pada'      => 'datetime',
        'dikirim_pada'      => 'datetime',
        'stok_dikembalikan' => 'boolean',
        'ongkir'            => 'integer',
        'kabari_whatsapp'   => 'boolean',
    ];

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class)->latest();
    }

    public function pesanWhatsapp(): HasMany
    {
        return $this->hasMany(PesanWhatsapp::class);
    }

    public function pesanEmail(): HasMany
    {
        return $this->hasMany(PesanEmail::class);
    }

    public function sudahLunas(): bool
    {
        return $this->status_bayar === 'lunas';
    }

    public function bisaDibayar(): bool
    {
        return in_array($this->status_bayar, [
            'belum_bayar',
            'pending',
        ], true)
        && $this->status !== 'dibatalkan';
    }

    public function labelBayar(): array
    {
        return match ($this->status_bayar) {
            'lunas'       => [__('web.lunas'), 'success'],
            'pending'     => [__('web.menunggu'), 'warning'],
            'gagal'       => [__('web.gagal'), 'danger'],
            'kedaluwarsa' => [__('web.kedaluwarsa'), 'secondary'],
            default       => [__('web.belum_dibayar'), 'secondary'],
        };
    }

    /**
     * Mengembalikan stok produk satu kali.
     */
    public function kembalikanStok(): void
    {
        if ($this->stok_dikembalikan) {
            return;
        }

        $this->loadMissing('detailPesanans');

        foreach ($this->detailPesanans as $baris) {
            if (! $baris->produk_id) {
                continue;
            }

            $produk = Produk::lockForUpdate()->find($baris->produk_id);

            if ($produk) {
                $produk->increment('stok', $baris->jumlah);
            }
        }

        $this->stok_dikembalikan = true;
    }

    /**
     * Pesanan lunas yang belum dikirim atau diselesaikan.
     */
    public function scopePerluDikirim(Builder $query): Builder
    {
        return $query
            ->where('status_bayar', 'lunas')
            ->whereNotIn('status', [
                'dikirim',
                'selesai',
                'dibatalkan',
            ]);
    }
}
