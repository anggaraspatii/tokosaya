<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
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

        return response()->json(
            $agendas->concat($pesanans)->values()
        );
    }
}
