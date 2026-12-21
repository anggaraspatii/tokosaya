
@extends('emails.layout')

@section('judul', 'Pesanan Sedang Dikirim')

@section('konten')
    <h2>Pesanan Anda Sedang Dikirim! 🚚</h2>

    <p>Halo {{ $pesanan->nama_pemesan }},</p>

    <p>
        Kabar baik! Pesanan Anda sudah kami kirim dan sedang dalam perjalanan
        menuju alamat tujuan.
    </p>

    <div style="background: #f3f4f6; padding: 16px; border-radius: 8px; margin: 20px 0;">
        <p><strong>Nomor Pesanan:</strong></p>
        <p>{{ $pesanan->nomor_pesanan }}</p>
    </div>

    <p>
        Silakan menunggu pesanan Anda tiba. Terima kasih telah berbelanja
        di Tokosaya!
    </p>
@endsection
