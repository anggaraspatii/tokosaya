<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Diterima</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>Terima Kasih, Pesanan Anda Diterima!</h2>

    <p>Halo {{ $pesanan->nama_pemesan }},</p>

    <p>Pesanan Anda berhasil kami terima dan sedang diproses.</p>

    <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pesanan }}</p>
    <p><strong>Total Pesanan:</strong> Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
    <p><strong>Status Pembayaran:</strong> {{ $pesanan->status_bayar }}</p>
    <p><strong>Alamat Pengiriman:</strong> {{ $pesanan->alamat }}</p>

    <p>Silakan simpan nomor pesanan Anda untuk pengecekan selanjutnya.</p>

    <p>Terima kasih telah berbelanja di Tokosaya.</p>

    <hr>
    <small>Email ini dikirim otomatis oleh Tokosaya.</small>
</body>
</html>
