@extends('user_front.layouts.app')

@section('judul', __('web.contact'))

@section('konten')
<div class="container mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold mb-4">
        {{ __('web.contact') }}
    </h1>

    <p class="mb-8">
        {{ __('web.contact_intro') }}
    </p>

    <div class="bg-white p-8 rounded-lg shadow">

        <div class="mb-4">
            <h2 class="font-bold text-lg">{{ __('web.address') }}</h2>
            <p>{{ $toko->alamat ?: 'Alamat toko belum diatur.' }}</p>
        </div>

        <div class="mb-4">
            <h2 class="font-bold text-lg">{{ __('web.email') }}</h2>
            <p>{{ $toko->email ?: '-' }}</p>
        </div>

        <div class="mb-4">
            <h2 class="font-bold text-lg">{{ __('web.phone') }}</h2>
            <p>{{ $toko->telepon ?: '-' }}</p>
        </div>

        <div class="mb-6">
            <h2 class="font-bold text-lg">{{ __('web.operating_hours') }}</h2>
            <p>{{ __('web.schedule') }}</p>
        </div>

        <div class="mb-4">
            <h2 class="font-bold text-lg">Lokasi Toko</h2>

            <div id="peta-kontak"
                class="w-full rounded-lg bg-gray-100"
                style="height: 400px;">
                <p class="p-5">Memuat peta...</p>
            </div>

            <div id="peta-kontak-gagal"
                class="hidden bg-yellow-100 text-yellow-800 p-3 rounded-lg mt-3">
                Peta gagal dimuat. Silakan gunakan tautan Google Maps di bawah.
            </div>

            <div class="flex flex-wrap gap-4 mt-4">
                <a
                    href="https://www.google.com/maps?q={{ $toko->lintang }},{{ $toko->bujur }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-blue-600 underline">
                    Buka di Google Maps
                </a>

                <a
                    href="https://www.google.com/maps/dir/?api=1&destination={{ $toko->lintang }},{{ $toko->bujur }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-blue-600 underline">
                    Petunjuk Arah
                </a>
            </div>
        </div>

    </div>
</div>

<script>
    async function initPetaKontak() {
        const elemen = document.getElementById('peta-kontak');

        try {
            const { Map } = await google.maps.importLibrary('maps');

            const posisi = {
                lat: Number(@json($toko->lintang)),
                lng: Number(@json($toko->bujur))
            };

            const peta = new Map(elemen, {
                center: posisi,
                zoom: Number(@json($toko->zoom)),
                mapId: @json(config('maps.map_id')),
                gestureHandling: 'cooperative',
                disableDefaultUI: false
            });

            new google.maps.marker.AdvancedMarkerElement({
                map: peta,
                position: posisi,
                title: @json($toko->nama_toko)
            });

        } catch (error) {
            console.error('Peta kontak gagal dimuat:', error);
            document.getElementById('peta-kontak-gagal')
                .classList.remove('hidden');
            elemen.innerHTML = 'Peta tidak tersedia.';
        }
    }

    window.gm_authFailure = function () {
        document.getElementById('peta-kontak-gagal')
            ?.classList.remove('hidden');
    };
</script>

@if(config('maps.kunci'))
    <script async
        src="https://maps.googleapis.com/maps/api/js?key={{ config('maps.kunci') }}&callback=initPetaKontak&v=weekly&libraries=marker">
    </script>
@endif

@endsection
