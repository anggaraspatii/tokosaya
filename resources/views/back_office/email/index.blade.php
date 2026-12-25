
@extends('back_office.layouts.app')

@section('judul-halaman', 'Riwayat Email')

@section('konten')
<div class="container-fluid py-4">

    {{-- Notifikasi --}}
    @foreach (['sukses', 'gagal'] as $tipe)
        @if (session($tipe))
            <div class="alert alert-{{ $tipe === 'gagal' ? 'danger' : 'success' }} alert-dismissible fade show">
                {{ session($tipe) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Informasi pengiriman --}}
    <div class="alert alert-light border mb-4">
        <strong>Informasi Pengiriman Email</strong>
        <div class="mt-2">
            Terkirim dalam 24 jam terakhir:
            <strong>{{ $terkirimHariIni }}</strong>
            dari batas {{ config('mail.batas_harian') }} email.
        </div>

        @if (config('mail.alihkan_ke'))
            <div class="text-warning mt-1">
                <i class="bi bi-exclamation-triangle"></i>
                Mode uji aktif: semua email dialihkan ke alamat pengujian.
            </div>
        @endif
    </div>

    {{-- Tabel riwayat --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Pengiriman Email</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Email Tujuan</th>
                        <th>Jenis Email</th>
                        <th>Nomor Pesanan</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarEmail as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($daftarEmail->currentPage() - 1) * $daftarEmail->perPage() }}
                            </td>

                            <td>
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>{{ $item->tujuan }}</td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                            </td>

                            <td>
                                {{ $item->pesanan?->nomor_pesanan ?? '-' }}
                            </td>

                            <td style="min-width: 220px;">
                                {{ $item->subjek }}
                            </td>

                            <td>
                                @if ($item->berhasil)
                                    <span class="badge text-bg-success">
                                        Berhasil dikirim
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">
                                        Gagal
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->alasan ?: '-' }}
                            </td>

                            <td>
                                @if (!$item->berhasil)
                                    <form
                                        action="{{ route('back-office.email.kirim_ulang', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Kirim ulang email ini?')"
                                    >
                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-warning">
                                            <i class="bi bi-arrow-repeat"></i>
                                            Kirim Ulang
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Sudah dikirim</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada riwayat email.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $daftarEmail->links() }}
        </div>
    </div>
</div>
@endsection
