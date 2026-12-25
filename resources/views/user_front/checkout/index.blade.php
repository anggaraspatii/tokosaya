
@extends('user_front.layouts.app')

@section('judul', 'Checkout')

@section('konten')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            <p class="font-bold mb-2">Periksa kembali data Anda:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-6">Informasi Pemesan</h2>

            <form id="form-checkout"
                  action="{{ route('checkout.store') }}"
                  method="POST">
                @csrf

                <div class="mb-5">
                    <label for="nama_pemesan" class="block font-semibold mb-2">
                        Nama lengkap
                    </label>
                    <input type="text" id="nama_pemesan"
                           name="nama_pemesan"
                           value="{{ old('nama_pemesan') }}"
                           class="w-full border rounded-lg px-4 py-3"
                           maxlength="255" required>
                </div>

                <div class="mb-5">
                    <label for="telepon" class="block font-semibold mb-2">
                        Nomor telepon
                    </label>
                    <input type="tel" id="telepon" name="telepon"
                           value="{{ old('telepon') }}"
                           class="w-full border rounded-lg px-4 py-3"
                           maxlength="30" required>
                </div>

                <div class="mb-5">
                    <label for="email" class="block font-semibold mb-2">
                        Email
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full border rounded-lg px-4 py-3"
                           maxlength="255" required>
                </div>

                <hr class="my-6">

                <h2 class="text-xl font-bold mb-5">Alamat Pengiriman</h2>

                <div class="mb-5">
                    <label for="provinsi_id" class="block font-semibold mb-2">
                        Provinsi
                    </label>
                    <select id="provinsi_id" name="provinsi_id"
                            class="w-full border rounded-lg px-4 py-3" required>
                        <option value="">Pilih provinsi</option>
                        @foreach ($daftarProvinsi as $provinsi)
                            <option value="{{ $provinsi->id }}"
                                @selected(old('provinsi_id') == $provinsi->id)>
                                {{ $provinsi->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label for="kota_id" class="block font-semibold mb-2">
                        Kota / Kabupaten
                    </label>
                    <select id="kota_id" name="kota_id"
                            class="w-full border rounded-lg px-4 py-3"
                            required disabled>
                        <option value="">Pilih provinsi terlebih dahulu</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label for="kecamatan_id" class="block font-semibold mb-2">
                        Kecamatan
                    </label>
                    <select id="kecamatan_id" name="kecamatan_id"
                            class="w-full border rounded-lg px-4 py-3"
                            required disabled>
                        <option value="">Pilih kota terlebih dahulu</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label for="kode_pos" class="block font-semibold mb-2">
                        Kode Pos
                    </label>
                    <input type="text" id="kode_pos" name="kode_pos"
                           value="{{ old('kode_pos') }}"
                           class="w-full border rounded-lg px-4 py-3"
                           maxlength="10">
                </div>

                <div class="mb-5">
                    <label for="alamat" class="block font-semibold mb-2">
                        Alamat lengkap (nama jalan, nomor rumah, dll.)
                    </label>
                    <textarea id="alamat" name="alamat" rows="4"
                              class="w-full border rounded-lg px-4 py-3"
                              maxlength="2000" required>{{ old('alamat') }}</textarea>
                </div>

                <hr class="my-6">

                <h2 class="text-xl font-bold mb-5">Pengiriman</h2>

                <p class="text-sm text-gray-600 mb-3">
                    Berat total: {{ number_format($totalBerat, 0, ',', '.') }} gram
                </p>

                <div class="mb-5">
                    <label for="layanan" class="block font-semibold mb-2">
                        Pilih kurir dan layanan
                    </label>
                    <select id="layanan" name="layanan"
                            class="w-full border rounded-lg px-4 py-3"
                            required disabled>
                        <option value="">Pilih kecamatan terlebih dahulu</option>
                    </select>
                    <p id="status-ongkir" class="text-sm text-gray-600 mt-2"
                       role="status"></p>
                </div>

                <div class="mb-5">
                    <label for="catatan" class="block font-semibold mb-2">
                        Catatan (opsional)
                    </label>
                    <textarea id="catatan" name="catatan" rows="3"
                              class="w-full border rounded-lg px-4 py-3"
                              maxlength="2000">{{ old('catatan') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="kabari_whatsapp" value="1"
                               @checked(old('kabari_whatsapp'))>
                        <span class="text-sm">Saya bersedia menerima notifikasi WhatsApp.</span>
                    </label>
                </div>

                <button type="submit"
                        style="display:block;width:100%;background-color:#2563eb;color:white;padding:12px 24px;border-radius:8px;border:none;cursor:pointer;">
                    Buat Pesanan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-6 h-fit">
            <h2 class="text-xl font-bold mb-6">Ringkasan Belanja</h2>

            <div class="divide-y">
                @foreach ($items as $item)
                    <div class="py-4 flex justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $item['produk']->nama }}</p>
                            <p class="text-gray-600 text-sm">
                                {{ $item['jumlah'] }} ×
                                Rp {{ number_format((float) $item['harga'], 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="font-semibold whitespace-nowrap">
                            Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="border-t mt-4 pt-4 space-y-3">
                <div class="flex justify-between gap-4">
                    <span>Subtotal</span>
                    <span id="subtotal"
                          data-value="{{ $totalHarga }}">
                        Rp {{ number_format((float) $totalHarga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span>Ongkos kirim</span>
                    <span id="tampilan-ongkir">Belum dihitung</span>
                </div>

                <div class="border-t pt-4 flex justify-between gap-4 text-xl font-bold">
                    <span>Total</span>
                    <span id="total-belanja">
                        Rp {{ number_format((float) $totalHarga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <a href="{{ route('keranjang.index') }}"
               class="block text-center mt-6 text-blue-600 hover:underline">
                Kembali ke keranjang
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const provinsi = document.getElementById('provinsi_id');
    const kota = document.getElementById('kota_id');
    const kecamatan = document.getElementById('kecamatan_id');
    const kodePos = document.getElementById('kode_pos');
    const layanan = document.getElementById('layanan');

    const statusOngkir = document.getElementById('status-ongkir');
    const tampilanOngkir = document.getElementById('tampilan-ongkir');
    const totalBelanja = document.getElementById('total-belanja');
    const subtotal = Number(document.getElementById('subtotal').dataset.value);

    const token = document.querySelector(
        '#form-checkout input[name="_token"]'
    ).value;

    const formatRupiah = angka =>
        'Rp ' + Number(angka).toLocaleString('id-ID');

    function resetOngkir() {
        layanan.innerHTML = '<option value="">Pilih kecamatan terlebih dahulu</option>';
        layanan.disabled = true;
        tampilanOngkir.textContent = 'Belum dihitung';
        totalBelanja.textContent = formatRupiah(subtotal);
    }

    async function ambilData(url) {
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil data. Silakan coba lagi.');
        }

        return await response.json();
    }

    provinsi.addEventListener('change', async function () {
        kota.innerHTML = '<option value="">Memuat kota...</option>';
        kota.disabled = true;
        kecamatan.innerHTML = '<option value="">Pilih kota terlebih dahulu</option>';
        kecamatan.disabled = true;
        kodePos.value = '';
        resetOngkir();

        if (!this.value) {
            kota.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
            return;
        }

        try {
            const data = await ambilData(
                `/ongkir/provinsi/${this.value}/kota`
            );

            kota.innerHTML = '<option value="">Pilih kota/kabupaten</option>';

            data.forEach(item => {
                kota.add(new Option(item.nama, item.id));
            });

            kota.disabled = false;
        } catch (error) {
            kota.innerHTML = '<option value="">Gagal memuat kota</option>';
            statusOngkir.textContent = error.message;
        }
    });

    kota.addEventListener('change', async function () {
        kecamatan.innerHTML = '<option value="">Memuat kecamatan...</option>';
        kecamatan.disabled = true;
        kodePos.value = '';
        resetOngkir();

        if (!this.value) {
            kecamatan.innerHTML = '<option value="">Pilih kota terlebih dahulu</option>';
            return;
        }

        try {
            const data = await ambilData(
                `/ongkir/kota/${this.value}/kecamatan`
            );

            kecamatan.innerHTML = '<option value="">Pilih kecamatan</option>';

            data.forEach(item => {
                const option = new Option(item.nama, item.id);
                option.dataset.kodePos = item.kode_pos || '';
                kecamatan.add(option);
            });

            kecamatan.disabled = false;
        } catch (error) {
            kecamatan.innerHTML = '<option value="">Gagal memuat kecamatan</option>';
            statusOngkir.textContent = error.message;
        }
    });

    kecamatan.addEventListener('change', async function () {
        resetOngkir();
        kodePos.value = '';

        const pilihan = this.selectedOptions[0];

        if (!this.value) return;

        if (pilihan.dataset.kodePos) {
            kodePos.value = pilihan.dataset.kodePos;
        }

        layanan.innerHTML = '<option value="">Menghitung ongkir...</option>';
        statusOngkir.textContent = 'Sedang menghitung biaya pengiriman...';

        try {
            const response = await fetch('{{ route('ongkir.hitung') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    kecamatan_id: this.value
                })
            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(hasil.pesan || 'Gagal menghitung ongkir.');
            }

            layanan.innerHTML = '<option value="">Pilih layanan pengiriman</option>';

            hasil.layanan.forEach(item => {
                const teks = `${item.kurir} - ${item.layanan} | ${formatRupiah(item.biaya)}${item.estimasi ? ' | ' + item.estimasi : ''}`;
                const option = new Option(teks, item.kode);
                option.dataset.biaya = item.biaya;
                layanan.add(option);
            });

            layanan.disabled = hasil.layanan.length === 0;

            statusOngkir.textContent = hasil.layanan.length
                ? 'Pilih layanan pengiriman yang tersedia.'
                : 'Tidak ada layanan pengiriman untuk wilayah ini.';
        } catch (error) {
            layanan.innerHTML = '<option value="">Gagal menghitung ongkir</option>';
            statusOngkir.textContent = error.message;
        }
    });

    layanan.addEventListener('change', function () {
        const pilihan = this.selectedOptions[0];

        if (!this.value) {
            tampilanOngkir.textContent = 'Belum dihitung';
            totalBelanja.textContent = formatRupiah(subtotal);
            return;
        }

        const biaya = Number(pilihan.dataset.biaya || 0);

        tampilanOngkir.textContent = formatRupiah(biaya);
        totalBelanja.textContent = formatRupiah(subtotal + biaya);
    });

    // Pulihkan pilihan wilayah jika validasi checkout sebelumnya gagal.
    const provinsiLama = @json(old('provinsi_id'));
    const kotaLama = @json(old('kota_id'));
    const kecamatanLama = @json(old('kecamatan_id'));
    const layananLama = @json(old('layanan'));

    async function pulihkanPilihan() {
        if (!provinsiLama) return;

        provinsi.value = provinsiLama;
        provinsi.dispatchEvent(new Event('change'));

        try {
            const dataKota = await ambilData(
                `/ongkir/provinsi/${provinsiLama}/kota`
            );

            kota.innerHTML = '<option value="">Pilih kota/kabupaten</option>';
            dataKota.forEach(item => kota.add(new Option(item.nama, item.id)));
            kota.disabled = false;

            if (!kotaLama) return;

            kota.value = kotaLama;
            const dataKecamatan = await ambilData(
                `/ongkir/kota/${kotaLama}/kecamatan`
            );

            kecamatan.innerHTML = '<option value="">Pilih kecamatan</option>';
            dataKecamatan.forEach(item => {
                const option = new Option(item.nama, item.id);
                option.dataset.kodePos = item.kode_pos || '';
                kecamatan.add(option);
            });
            kecamatan.disabled = false;

            if (!kecamatanLama) return;

            kecamatan.value = kecamatanLama;
            kecamatan.dispatchEvent(new Event('change'));

            const response = await fetch('{{ route('ongkir.hitung') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    kecamatan_id: kecamatanLama
                })
            });

            const hasil = await response.json();
            if (!response.ok) throw new Error('Gagal memulihkan ongkir.');

            layanan.innerHTML = '<option value="">Pilih layanan pengiriman</option>';

            hasil.layanan.forEach(item => {
                const option = new Option(
                    `${item.kurir} - ${item.layanan} | ${formatRupiah(item.biaya)}`,
                    item.kode
                );
                option.dataset.biaya = item.biaya;
                layanan.add(option);
            });

            layanan.disabled = false;

            if (layananLama) {
                layanan.value = layananLama;
                layanan.dispatchEvent(new Event('change'));
            }
        } catch (error) {
            statusOngkir.textContent = error.message;
        }
    }

    pulihkanPilihan();
});
</script>
@endpush
