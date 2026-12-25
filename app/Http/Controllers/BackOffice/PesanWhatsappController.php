<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\PesanWhatsapp;
use App\Services\WhatsApp;
use Illuminate\Http\Request;

class PesanWhatsappController extends Controller
{
    public function index()
    {
        $pesan = PesanWhatsapp::with('pesanan:id,nomor_pesanan')
            ->latest()
            ->paginate(20);

        return view('back_office.whatsapp.index', compact('pesan'));
    }

    public function kirimUlang(
        PesanWhatsapp $pesan,
        WhatsApp $whatsapp
    ) {
        if ($pesan->berhasil) {
            return back()->with(
                'info',
                'Pesan tersebut sudah berhasil dikirim sebelumnya.'
            );
        }

        $hasil = $whatsapp->kirim(
            $pesan->tujuan,
            $pesan->isi,
            $pesan->jenis,
            $pesan->pesanan
        );

        if ($hasil->berhasil) {
            return back()->with(
                'success',
                'Pengiriman ulang berhasil diterima oleh Fonnte.'
            );
        }

        return back()->with(
            'error',
            'Pengiriman ulang gagal: ' . $hasil->alasan
        );
    }

    public function kirimUji(
        Request $request,
        WhatsApp $whatsapp
    ) {
        $data = $request->validate([
            'nomor' => ['required', 'string', 'max:20'],
            'isi' => ['required', 'string', 'max:2000'],
        ]);

        $nomor = $whatsapp->rapikanNomor($data['nomor']);

        if (!$nomor) {
            return back()
                ->withErrors(['nomor' => 'Format nomor WhatsApp tidak valid.'])
                ->withInput();
        }

        $hasil = $whatsapp->kirim(
            $nomor,
            $data['isi'],
            'uji'
        );

        if ($hasil->berhasil) {
            return back()->with(
                'success',
                'Pesan uji berhasil diterima oleh Fonnte.'
            );
        }

        return back()->with(
            'error',
            'Pesan uji gagal dikirim: ' . $hasil->alasan
        );
    }
}
