
@extends('back_office.layouts.app')

@section('judul-halaman', 'Detail Pesanan')

@section('konten')
<div class="container-fluid py-4">

    @php
        [$labelBayar, $warnaBayar] = $pesanan->labelBayar();
        $subtotalProduk = $pesanan->detailPesanans->sum('subtotal');
    @endphp

    {{-- INFORMASI PESANAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Informasi Pesanan</h3>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nomor Pesanan:</strong><br>{{ $pesanan->nomor_pesanan }}</p>
                    <p><strong>Tanggal:</strong><br>{{ $pesanan->created_at->format('d-m-Y H:i') }}</p>
                    <p><strong>Nama Pemesan:</strong><br>{{ $pesanan->nama_pemesan }}</p>
                    <p><strong>Telepon:</strong><br>{{ $pesanan->telepon }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Email:</strong><br>{{ $pesanan->email ?: '-' }}</p>
                    <p><strong>Catatan:</strong><br>{{ $pesanan->catatan ?: '-' }}</p>
                    <p><strong>Notifikasi WhatsApp:</strong><br>
                        {{ $pesanan->kabari_whatsapp ? 'Ya' : 'Tidak' }}
                    </p>
                </div>
            </div>

            <hr>

            <p><strong>Status Pesanan:</strong>
                <span class="badge text-bg-primary">
                    {{ ucfirst($pesanan->status) }}
                </span>
            </p>

            <form action="{{ route('back-office.pesanan.update-status', $pesanan->id) }}"
                  method="POST" class="mt-3">
                @csrf
                @method('PATCH')

                <label for="status" class="form-label">Ubah Status Pesanan</label>

                <div class="d-flex gap-2">
                    <select name="status" id="status" class="form-select" required>
                        <option value="baru" @selected($pesanan->status === 'baru')>Baru</option>
                        <option value="diproses" @selected($pesanan->status === 'diproses')>Diproses</option>
                        <option value="dikirim" @selected($pesanan->status === 'dikirim')>Dikirim</option>
                        <option value="selesai" @selected($pesanan->status === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($pesanan->status === 'dibatalkan')>Dibatalkan</option>
                    </select>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

                @error('status')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </form>
        </div>
    </div>

    {{-- DETAIL PRODUK --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Produk dalam Pesanan</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan->detailPesanans as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->nama_produk }}</td>
                            <td>Rp {{ number_format((float) $detail->harga, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada detail produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- INFORMASI PENGIRIMAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Informasi Pengiriman</h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Alamat:</strong><br>{{ $pesanan->alamat ?: '-' }}</p>
                    <p><strong>Provinsi:</strong><br>{{ $pesanan->provinsi ?: '-' }}</p>
                    <p><strong>Kota/Kabupaten:</strong><br>{{ $pesanan->kota ?: '-' }}</p>
                    <p><strong>Kecamatan:</strong><br>{{ $pesanan->kecamatan ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Kode Pos:</strong><br>{{ $pesanan->kode_pos ?: '-' }}</p>
                    <p><strong>Kurir:</strong><br>{{ $pesanan->kurir ?: '-' }}</p>
                    <p><strong>Layanan:</strong><br>{{ $pesanan->layanan_kurir ?: '-' }}</p>
                    <p><strong>Estimasi Pengiriman:</strong><br>{{ $pesanan->estimasi_kirim ?: '-' }}</p>
                    <p><strong>Berat Total:</strong><br>{{ number_format((int) $pesanan->berat_total) }} gram</p>
                </div>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Ringkasan Total</h3>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal Produk</span>
                <strong>Rp {{ number_format((float) $subtotalProduk, 0, ',', '.') }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Ongkos Kirim</span>
                <strong>Rp {{ number_format((float) $pesanan->ongkir, 0, ',', '.') }}</strong>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <h5>Total Pesanan</h5>
                <h5 class="text-success">
                    Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Informasi Pembayaran</h3>
        </div>

        <div class="card-body">
            <p>
                <strong>Status Pembayaran:</strong>
                <span class="badge text-bg-{{ $warnaBayar }}">
                    {{ $labelBayar }}
                </span>
            </p>

            <p><strong>Order ID Midtrans:</strong><br>{{ $pesanan->midtrans_order_id ?: '-' }}</p>
            <p><strong>Metode Pembayaran:</strong><br>{{ $pesanan->metode_bayar ?: '-' }}</p>
            <p><strong>Dibayar Pada:</strong><br>
                {{ $pesanan->dibayar_pada?->format('d-m-Y H:i:s') ?? '-' }}
            </p>

            @if ($pesanan->pembayaran->first())
                <p><strong>Transaction ID:</strong><br>
                    {{ $pesanan->pembayaran->first()->transaction_id ?: '-' }}
                </p>

                <p><strong>Transaction Status:</strong><br>
                    {{ $pesanan->pembayaran->first()->transaction_status ?: '-' }}
                </p>
            @endif
        </div>
    </div>

    {{-- RIWAYAT NOTIFIKASI MIDTRANS --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Riwayat Notifikasi Midtrans</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Transaction Status</th>
                        <th>Nominal</th>
                        <th>Signature Sah</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan->pembayaran as $bayar)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $bayar->transaction_status ?: '-' }}</td>
                            <td>Rp {{ number_format((float) $bayar->gross_amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($bayar->signature_sah)
                                    <span class="badge text-bg-success">Valid</span>
                                @else
                                    <span class="badge text-bg-danger">Tidak Sah</span>
                                @endif
                            </td>
                            <td>{{ $bayar->created_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada riwayat notifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('back-office.pesanan.index') }}" class="btn btn-secondary mb-4">
        Kembali ke Daftar Pesanan
    </a>

</div>
@endsection
