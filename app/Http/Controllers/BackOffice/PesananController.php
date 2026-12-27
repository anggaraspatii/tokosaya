<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\DetailPesanan;
use App\Services\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('pembayaran')
            ->latest()
            ->paginate(10);

        return view(
            'back_office.pesanan.index',
            compact('pesanans')
        );
    }

    public function show(int $id)
    {
        $pesanan = Pesanan::with([
            'detailPesanans',
            'pembayaran'
        ])->findOrFail($id);

        return view(
            'back_office.pesanan.show',
            compact('pesanan')
        );
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'baru',
                    'diproses',
                    'dikirim',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
        ]);

        $jadiDikirim = false;

        $hasil = DB::transaction(function () use (
            $request,
            $id,
            &$jadiDikirim
        ) {
            $pesanan = Pesanan::lockForUpdate()->findOrFail($id);

            $statusLama = $pesanan->status;

            if (
                $request->status === 'dibatalkan'
                && $pesanan->status_bayar === 'lunas'
            ) {
                return false;
            }

            if (
                $request->status === 'dibatalkan'
                && $pesanan->status_bayar === 'pending'
            ) {
                return 'pending';
            }

            if (
                $request->status === 'dibatalkan'
                && $pesanan->status !== 'dibatalkan'
            ) {
                $pesanan->kembalikanStok();
            }

            if (
                $request->status === 'dikirim'
                && $pesanan->status_bayar !== 'lunas'
            ) {
                return null;
            }

            if (
            $statusLama !== 'dikirim'
            && $request->status === 'dikirim'
            ) {
            $jadiDikirim = true;
            $pesanan->dikirim_pada = now();
            }
            $pesanan->status = $request->status;
            $pesanan->save();

            return true;
        });

        if ($hasil === false) {
            return back()->with(
                'error',
                'Pesanan sudah lunas dan tidak dapat dibatalkan.'
            );
        }

        if ($hasil === 'pending') {
            return back()->with(
                'error',
                'Pembayaran masih menunggu konfirmasi Midtrans. Pesanan belum dapat dibatalkan.'
            );
        }

        if ($hasil === null) {
            return back()->with(
                'error',
                'Pesanan belum lunas dan tidak dapat dikirim.'
            );
        }

        if ($jadiDikirim) {
            try {
                app(Notifikasi::class)->pesananDikirim(
                    Pesanan::findOrFail($id)
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('back-office.pesanan.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function create()
    {
        $kategoris = Kategori::with(['produks' => function ($query) {
            $query->where('status', true)
                ->where('stok', '>', 0)
                ->orderBy('nama');
        }])->orderBy('nama')->get();

        return view('back_office.pesanan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:2000'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'produk' => ['required', 'array', 'min:1'],
            'produk.*.id' => ['required', 'integer', 'exists:produks,id'],
            'produk.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $pesanan = DB::transaction(function () use ($validated) {
            $dataProduk = [];
            $totalHarga = 0;

            foreach ($validated['produk'] as $item) {
                $produk = Produk::whereKey($item['id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $item['jumlah'];

                if (!$produk->status || $produk->stok < $jumlah) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'produk' => 'Stok produk ' . $produk->nama . ' tidak mencukupi.',
                    ]);
                }

                $harga = (float) $produk->harga;
                $subtotal = $harga * $jumlah;

                $dataProduk[] = compact(
                    'produk',
                    'jumlah',
                    'harga',
                    'subtotal'
                );

                $totalHarga += $subtotal;
            }

            $pesanan = Pesanan::create([
                'nomor_pesanan' => 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'nama_pemesan' => $validated['nama_pemesan'],
                'telepon' => $validated['telepon'],
                'alamat' => $validated['alamat'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $totalHarga,
                'status' => 'baru',
                'status_bayar' => 'belum_bayar',
            ]);

            foreach ($dataProduk as $data) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $data['produk']->id,
                    'nama_produk' => $data['produk']->nama,
                    'harga' => $data['harga'],
                    'jumlah' => $data['jumlah'],
                    'subtotal' => $data['subtotal'],
                ]);

                $data['produk']->decrement('stok', $data['jumlah']);
            }

            return $pesanan;
        });

        return redirect()
            ->route('back-office.pesanan.show', $pesanan->id)
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }
}
