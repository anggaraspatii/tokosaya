@extends('emails.layout')

@section('judul', 'Pesanan Berhasil Diterima')

@section('konten')

    <h2>Halo, {{ $pesanan->nama_pemesan }}!</h2>

    <p>Terima kasih telah berbelanja di Tokosaya.</p>

    <p>Pesanan Anda sudah kami terima dan sedang menunggu proses pembayaran.</p>

    <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pesanan }}</p>

    <p><strong>Total Pembayaran:</strong>
        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
    </p>

    <p>Silakan lakukan pembayaran sesuai petunjuk yang tersedia pada halaman pesanan Anda.</p>

    <p>Terima kasih telah memilih Tokosaya!</p>

@endsection
