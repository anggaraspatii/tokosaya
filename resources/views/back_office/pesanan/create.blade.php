```blade
@extends('back_office.layouts.app')

@section('judul-halaman', 'Tambah Pesanan')

@section('konten')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Pesanan</h3>
        </div>

        <form action="{{ route('back-office.pesanan.store') }}" method="POST">
            @csrf

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label>Nama Pemesan</label>
                    <input type="text" name="nama_pemesan"
                        class="form-control" value="{{ old('nama_pemesan') }}" required>
                </div>

                <div class="mb-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon"
                        class="form-control" value="{{ old('telepon') }}" required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control">{{ old('catatan') }}</textarea>
                </div>

                <hr>
                <h5>Produk Pesanan</h5>

                <div class="mb-3">
    <label for="kategori">Pilih Kategori</label>
    <select id="kategori" class="form-select">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}">
                {{ $kategori->nama }}
            </option>
        @endforeach
    </select>
</div>

@foreach ($kategoris as $kategori)
    <div class="produk-kategori d-none"
         id="kategori-{{ $kategori->id }}">

        <h6 class="mt-3">{{ $kategori->nama }}</h6>

        @forelse ($kategori->produks as $produk)
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <label>{{ $produk->nama }}</label>
                    <div class="text-muted">
                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                        | Stok: {{ $produk->stok }}
                    </div>
                </div>

                <div class="col-md-3">
                    <input type="hidden"
                        name="produk[{{ $produk->id }}][id]"
                        value="{{ $produk->id }}">

                    <input type="number"
                        name="produk[{{ $produk->id }}][jumlah]"
                        class="form-control"
                        min="0"
                        max="{{ $produk->stok }}"
                        value="0">
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada produk tersedia.</p>
        @endforelse
    </div>
@endforeach

@if ($kategoris->isEmpty())
    <div class="alert alert-warning">
        Belum ada kategori produk.
    </div>
@endif
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary"
                    @disabled($produks->isEmpty())>
                    Simpan Pesanan
                </button>

                <a href="{{ route('back-office.pesanan.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kategori = document.getElementById('kategori');

    kategori.addEventListener('change', function () {
        document.querySelectorAll('.produk-kategori').forEach(function (item) {
            item.classList.add('d-none');
        });

        if (this.value) {
            document.getElementById('kategori-' + this.value)
                .classList.remove('d-none');
        }
    });
});
</script>
@endsection
