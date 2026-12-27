<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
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
    public function data(Request $request)
    {
        $validated = $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
        ]);

        $awal = Carbon::parse($validated['start'])->toDateString();
        $akhir = Carbon::parse($validated['end'])->toDateString();

        // Mengambil agenda admin sesuai rentang kalender.
        $agendas = Agenda::dalamRentang($awal, $akhir)
            ->get()
            ->map(fn ($agenda) => $agenda->keKalender());

        // Mengambil pesanan lunas yang belum dikirim.
        $pesanans = Pesanan::perluDikirim()
            ->whereNotNull('dibayar_pada')
            ->where('dibayar_pada', '>=', $awal)
            ->where('dibayar_pada', '<', $akhir)
            ->get()
            ->map(function ($pesanan) {
                $tanggal = $pesanan->dibayar_pada->toDateString();

                return [
                    'id' => 'pesanan-' . $pesanan->id,
                    'title' => 'Kirim: ' . $pesanan->nomor_pesanan,
                    'start' => $tanggal,
                    'end' => Carbon::parse($tanggal)
                        ->addDay()
                        ->toDateString(),
                    'allDay' => true,
                    'backgroundColor' => '#DC3545',
                    'color' => '#DC3545',
                    'borderColor' => '#DC3545',
                    'editable' => false,
                    'url' => route('back-office.pesanan.show', $pesanan->id),
                    'extendedProps' => [
                        'sumber' => 'pesanan',
                        'locked' => true,
                        'nomor_pesanan' => $pesanan->nomor_pesanan,
                    ],
                ];
            });

        // Mengambil pesanan yang sudah dikirim.
$pesananDikirim = Pesanan::where('status', 'dikirim')
    ->whereNotNull('dikirim_pada')
    ->where('dikirim_pada', '>=', $awal)
    ->where('dikirim_pada', '<', $akhir)
    ->get()
    ->map(function ($pesanan) {
        $tanggal = $pesanan->dikirim_pada->toDateString();

        return [
            'id' => 'dikirim-' . $pesanan->id,
            'title' => 'Dikirim: ' . $pesanan->nomor_pesanan,
            'start' => $tanggal,
            'allDay' => true,
            'backgroundColor' => '#E9ECEF',
            'borderColor' => '#CED4DA',
            'textColor' => '#000000',
            'color' => '#E9ECEF',
            'editable' => false,
            'url' => route('back-office.pesanan.show', $pesanan->id),
            'extendedProps' => [
                'sumber' => 'pesanan_dikirim',
                'locked' => true,
            ],
        ];
    });

    return response()->json(
    $agendas
        ->concat($pesanans)
        ->concat($pesananDikirim)
        ->values()
    );
    }

    public function update(Request $request, Agenda $agenda)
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

        $agenda->update($validated);

        return response()->json([
            'message' => 'Agenda berhasil diperbarui.',
            'event' => $agenda->fresh()->keKalender(),
        ]);
    }


    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return response()->json([
            'message' => 'Agenda berhasil dihapus.',
        ]);
    }

public function geser(Request $request, Agenda $agenda)
{
    $validated = $request->validate([
        'start' => ['required', 'date'],
        'end' => ['required', 'date', 'after:start'],
    ]);

    $tanggalMulai = Carbon::parse($validated['start'])->toDateString();

    $tanggalSelesai = Carbon::parse($validated['end'])
        ->subDay()
        ->toDateString();

    if ($tanggalSelesai < $tanggalMulai) {
        return response()->json([
            'message' => 'Rentang tanggal agenda tidak valid.',
        ], 422);
    }

    $agenda->update([
        'tanggal_mulai' => $tanggalMulai,
        'tanggal_selesai' => $tanggalSelesai,
    ]);

    return response()->json([
        'message' => 'Jadwal agenda berhasil diperbarui.',
        'event' => $agenda->fresh()->keKalender(),
    ]);
}
}
