<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanToko extends Model
{
    protected $table = 'pengaturan_tokos';

    protected $fillable = [
        'nama_toko',
        'alamat',
        'telepon',
        'email',
        'lintang',
        'bujur',
        'zoom',
    ];

    protected $casts = [
        'lintang' => 'decimal:7',
        'bujur' => 'decimal:7',
        'zoom' => 'integer',
    ];

    public static function utama()
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'nama_toko' => 'Tokosaya',
                'alamat' => '',
                'telepon' => '',
                'email' => '',
                'lintang' => config('maps.awal.lintang'),
                'bujur' => config('maps.awal.bujur'),
                'zoom' => config('maps.awal.zoom'),
            ]
        );
    }
}
