<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanWhatsapp extends Model
{
    protected $table = 'pesan_whatsapps';

    protected $fillable = [
        'pesanan_id',
        'jenis',
        'tujuan',
        'isi',
        'berhasil',
        'fonnte_id',
        'alasan',
    ];

    protected function casts(): array
    {
        return [
            'berhasil' => 'boolean',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }
}
