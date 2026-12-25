<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Berhasil</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>Pembayaran Berhasil!</h2>

    <p>Halo {{ $pesanan->nama_pemesan }},</p>

    <p>Pembayaran untuk pesanan Anda telah kami terima.</p>

    <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pesanan }}</p>
    <p><strong>Total Pembayaran:</strong> Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $pesanan->metode_bayar ?? '-' }}</p>
    <p><strong>Tanggal Pembayaran:</strong> {{ $pesanan->dibayar_pada ?? '-' }}</p>

    <p>Pesanan Anda akan segera kami proses untuk pengiriman.</p>

    <p>Terima kasih telah berbelanja di Tokosaya.</p>

    <hr>
    <small>Email ini dikirim otomatis oleh Tokosaya.</small>
</body>
</html>
