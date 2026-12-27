@extends('back_office.layouts.app')

@section('judul-halaman', 'Dashboard')

@section('konten')
@push('css')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/skeleton.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/themes/classic/theme.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/themes/classic/palette.css" rel="stylesheet">
@endpush
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Dashboard TokoSaya</h3>
        </div>

        <div class="card-body">
            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>.
            </p>

            <a href="{{ route('back-office.produk.index') }}"
               class="btn btn-primary">
                <i class="bi bi-box-seam me-1"></i>
                Halaman Produk
            </a>

            <a href="{{ route('back-office.pesanan.index') }}"
               class="btn btn-success">
                <i class="bi bi-receipt me-1"></i>
                Daftar Pesanan
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-4">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $jumlahPesananBaru }}</h3>
                    <p>Pesanan Baru</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-cart"></i>
                </div>
                <a href="{{ route('back-office.pesanan.index') }}"
                   class="small-box-footer link-light">
                    Lihat Daftar Pesanan
                    <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>
    </div>
        <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Kalender Agenda TokoSaya</h3>
        </div>

        <div class="card-body">
            <div class="form-check mb-3">
    <input
        class="form-check-input"
        type="checkbox"
        id="tampilkanPesananDikirim"
        checked
    >
    <label class="form-check-label" for="tampilkanPesananDikirim">
        Tampilkan Pesanan yang Sudah Dikirim
    </label>
</div>
            <div id="kalender"
                data-url-data="{{ route('back-office.agenda.data') }}"
                data-url-simpan="{{ route('back-office.agenda.store') }}"
                data-url-agenda="{{ url('back-office/agenda') }}">
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalAgenda" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAgenda">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalAgenda">
                        Tambah Agenda
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="agendaId">

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Agenda</label>
                        <input type="text" class="form-control"
                            id="judul" name="judul" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Agenda</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="promosi">Promosi</option>
                            <option value="pengiriman">Pengiriman</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">
                            Tanggal Mulai
                        </label>
                        <input type="date" class="form-control"
                            id="tanggal_mulai" name="tanggal_mulai" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">
                            Tanggal Selesai
                        </label>
                        <input type="date" class="form-control"
                            id="tanggal_selesai" name="tanggal_selesai" required>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">
                            Keterangan
                        </label>
                        <textarea class="form-control"
                            id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger me-auto"
                        id="hapusAgenda" hidden>
                        Hapus
                    </button>

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Agenda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/all/global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/themes/classic/global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.2.0/locales/id/global.js"></script>
    <script src="{{ asset('back_office/js/kalender.js') }}"></script>
@endpush

@endsection
