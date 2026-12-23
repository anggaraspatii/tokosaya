<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Agenda extends Model
{
    protected $fillable = [
        'judul',
        'jenis',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public const WARNA = [
        'promosi' => '#2E7D32',
        'pengiriman' => '#1565C0',
        'lainnya' => '#6C757D',
    ];

    public const LABEL = [
        'promosi' => 'Promosi',
        'pengiriman' => 'Pengiriman',
        'lainnya' => 'Lainnya',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDalamRentang(
        Builder $query,
        string $awal,
        string $akhir
    ): Builder {
        return $query
            ->where('tanggal_mulai', '<', $akhir)
            ->where('tanggal_selesai', '>=', $awal);
    }

    public function keKalender(): array
    {
        return [
            'id' => 'agenda-' . $this->id,
            'title' => $this->judul,
            'start' => $this->tanggal_mulai->format('Y-m-d'),
            'end' => $this->tanggal_selesai
                ->copy()
                ->addDay()
                ->format('Y-m-d'),
            'allDay' => true,
            'backgroundColor' => self::WARNA[$this->jenis],
            'borderColor' => self::WARNA[$this->jenis],
            'extendedProps' => [
                'sumber' => 'agenda',
                'jenis' => $this->jenis,
                'selesai' => $this->tanggal_selesai->format('Y-m-d'),
                'keterangan' => $this->keterangan,
            ],
        ];
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:promosi,pengiriman,lainnya'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = auth()->id();

        $agenda = Agenda::create($validated);

        return response()->json([
            'message' => 'Agenda berhasil ditambahkan.',
            'event' => $agenda->keKalender(),
        ], 201);
    }

}
