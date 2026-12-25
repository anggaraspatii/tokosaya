
@extends('back_office.layouts.app')

@section('judul-halaman', 'Riwayat WhatsApp')

@section('konten')
<div class="container-fluid py-4">

    {{-- Notifikasi --}}
    @foreach (['success', 'error', 'info'] as $tipe)
        @if (session($tipe))
            <div class="alert alert-{{ $tipe === 'error' ? 'danger' : $tipe }} alert-dismissible fade show">
                {{ session($tipe) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form pesan uji --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Kirim Pesan Uji WhatsApp</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('back-office.whatsapp.kirim_uji') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nomor" class="form-label">Nomor WhatsApp</label>
                    <input
                        type="text"
                        name="nomor"
                        id="nomor"
                        class="form-control"
                        value="{{ old('nomor') }}"
                        placeholder="08xxxxxxxxxx"
                        required
                    >
                    <small class="text-muted">
                        Format nomor Indonesia, misalnya 08xxxxxxxxxx.
                    </small>
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Pesan</label>
                    <textarea
                        name="isi"
                        id="isi"
                        class="form-control"
                        rows="3"
                        maxlength="2000"
                        required
                    >{{ old('isi') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-whatsapp"></i>
                    Kirim Pesan Uji
                </button>
            </form>
        </div>
    </div>

    {{-- Tabel riwayat --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Pengiriman WhatsApp</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nomor Tujuan</th>
                        <th>Jenis Pesan</th>
                        <th>Nomor Pesanan</th>
                        <th>Isi Pesan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesan as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($pesan->currentPage() - 1) * $pesan->perPage() }}
                            </td>

                            <td>
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>{{ $item->tujuan }}</td>

                            <td>{{ ucfirst(str_replace('_', ' ', $item->jenis)) }}</td>

                            <td>
                                {{ $item->pesanan?->nomor_pesanan ?? '-' }}
                            </td>

                            <td style="min-width: 220px; white-space: pre-line;">
                                {{ $item->isi }}
                            </td>

                            <td>
                                @if ($item->berhasil)
                                    <span class="badge text-bg-success">Berhasil diterima Fonnte</span>
                                @else
                                    <span class="badge text-bg-danger">Gagal</span>
                                @endif
                            </td>

                            <td>
                                {{ $item->alasan ?: ($item->fonnte_id ? 'ID: '.$item->fonnte_id : '-') }}
                            </td>

                            <td>
                                @if (!$item->berhasil)
                                    <form
                                        action="{{ route('back-office.whatsapp.kirim_ulang', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Kirim ulang pesan ini?')"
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
                                Belum ada riwayat pesan WhatsApp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $pesan->links() }}
        </div>
    </div>
</div>
@endsection
