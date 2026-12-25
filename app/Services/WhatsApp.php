<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\PesanWhatsapp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsApp
{
    public function rapikanNomor(?string $nomor): ?string
    {
        if (!$nomor) {
            return null;
        }

        $nomor = preg_replace('/\D+/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62' . $nomor;
        }

        return preg_match('/^628\d{7,12}$/', $nomor)
            ? $nomor
            : null;
    }

    public function kirim(
        string $nomor,
        string $isi,
        string $jenis,
        ?Pesanan $pesanan = null
    ): PesanWhatsapp {
        $tujuanAsli = $this->rapikanNomor(
            config('fonnte.alihkan_ke') ?: $nomor
        );

        $alasanBatas = 'Batas pengiriman 5 pesan per jam tercapai.';

        $catat = function (string $tujuan) use ($pesanan, $jenis, $isi) {
            return PesanWhatsapp::create([
                'pesanan_id' => $pesanan?->id,
                'jenis' => $jenis,
                'tujuan' => $tujuan,
                'isi' => $isi,
                'berhasil' => false,
            ]);
        };

        if (!$tujuanAsli) {
            $pesan = $catat('tidak_valid');
            $pesan->update([
                'alasan' => 'Nomor WhatsApp tidak valid.',
            ]);

            return $pesan->fresh();
        }

        if (!config('fonnte.aktif')) {
            $pesan = $catat($tujuanAsli);
            $pesan->update([
                'alasan' => 'Pengiriman WhatsApp sedang dinonaktifkan.',
            ]);

            return $pesan->fresh();
        }

        $token = config('fonnte.token');

        if (!$token) {
            $pesan = $catat($tujuanAsli);
            $pesan->update([
                'alasan' => 'Token Fonnte belum dikonfigurasi.',
            ]);

            return $pesan->fresh();
        }

        $batas = max(1, (int) config('fonnte.batas_per_jam', 5));

        // Hitung percobaan sebelumnya dalam satu jam terakhir.
        // Penolakan karena kuota habis tidak dihitung sebagai percobaan kirim.
        $jumlah = PesanWhatsapp::where('tujuan', $tujuanAsli)
            ->where('created_at', '>=', now()->subHour())
            ->where(function ($query) use ($alasanBatas) {
                $query->whereNull('alasan')
                    ->orWhere('alasan', '!=', $alasanBatas);
            })
            ->count();

        if ($jumlah >= $batas) {
            $pesan = $catat($tujuanAsli);
            $pesan->update([
                'alasan' => $alasanBatas,
            ]);

            return $pesan->fresh();
        }

        $catat = $catat($tujuanAsli);

        $gagal = function (string $alasan) use ($catat) {
            $catat->update(['alasan' => $alasan]);

            Log::warning('Pengiriman WhatsApp gagal', [
                'pesan_id' => $catat->id,
                'alasan' => $alasan,
            ]);

            return $catat->fresh();
        };

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->asForm()
                ->acceptJson()
                ->timeout(8)
                ->post(config('fonnte.url'), [
                    'target' => $tujuanAsli,
                    'message' => $isi,
                ]);

            $data = $response->json();

            if (
                !$response->successful()
                || !is_array($data)
                || ($data['status'] ?? false) !== true
            ) {
                $alasan = is_array($data)
                    ? ($data['reason'] ?? 'Fonnte menolak pengiriman pesan.')
                    : 'Respons Fonnte tidak valid.';

                return $gagal($alasan);
            }

            $fonnteId = $data['id'][0] ?? null;

            $catat->update([
                'berhasil' => true,
                'fonnte_id' => $fonnteId,
                'alasan' => null,
            ]);

            return $catat->fresh();

        } catch (\Throwable $e) {
            return $gagal('Gagal menghubungi Fonnte. Periksa koneksi dan konfigurasi API.');
        }
    }
}
