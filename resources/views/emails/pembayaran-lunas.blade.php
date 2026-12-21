@extends('emails.layout')

@section('judul', 'Pembayaran Berhasil')

@section('konten')

    <h2>Halo, {{ $pesanan->nama_pemesan }}!</h2>

    <p>Kabar baik! Pembayaran pesanan Anda telah berhasil kami terima.</p>

    <p>Berikut detail pesanan Anda:</p>

    <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pesanan }}</p>

    <p><strong>Total Pembayaran:</strong>
        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
    </p>

    <p>Pesanan Anda akan segera kami proses.</p>

    <p>Terima kasih telah berbelanja di Tokosaya!</p>

@endsection
