<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Sedang Dikirim</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>Pesanan Anda Sedang Dikirim!</h2>

    <p>Halo {{ $pesanan->nama_pemesan }},</p>

    <p>Kabar baik! Pesanan Anda sudah diserahkan kepada kurir.</p>

    <p><strong>Nomor Pesanan:</strong> {{ $pesanan->nomor_pesanan }}</p>
    <p><strong>Kurir:</strong> {{ $pesanan->kurir ?? '-' }}</p>
    <p><strong>Layanan:</strong> {{ $pesanan->layanan_kurir ?? '-' }}</p>
    <p><strong>Estimasi Pengiriman:</strong> {{ $pesanan->estimasi_kirim ?? '-' }}</p>
    <p><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>

    <p>Terima kasih telah berbelanja di Tokosaya.</p>

    <hr>
    <small>Email ini dikirim otomatis oleh Tokosaya.</small>
</body>
</html>
