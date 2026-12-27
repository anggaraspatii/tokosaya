
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Toko - TokoSaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">TokoSaya Admin</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg">
                Logout
            </button>
        </form>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Pengaturan Toko
                </h2>

                <a href="{{ route('back-office.dashboard') }}"
                   class="text-blue-600 hover:underline">
                    Kembali
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('back-office.pengaturan-toko.update') }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-medium mb-2">Nama Toko</label>
                    <input type="text" name="nama_toko"
                        value="{{ old('nama_toko', $toko->nama_toko) }}"
                        class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-2">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full border rounded-lg p-3">{{ old('alamat', $toko->alamat) }}</textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label class="block font-medium mb-2">Telepon</label>
                        <input type="text" name="telepon"
                            value="{{ old('telepon', $toko->telepon) }}"
                            class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $toko->email) }}"
                            class="w-full border rounded-lg p-3">
                    </div>
                </div>

                <h3 class="text-lg font-bold mt-5 mb-3">Lokasi Toko</h3>
                <p class="text-gray-600 mb-4">
                    Geser penanda pada peta atau klik lokasi yang diinginkan.
                </p>

                <div id="peta-toko"
                    class="w-full bg-gray-200 rounded-lg mb-4"
                    style="height: 400px;">
                    <div class="p-5 text-gray-600">
                        Peta akan dimuat di sini.
                    </div>
                </div>

                <div id="peta-gagal"
                    class="hidden bg-yellow-100 text-yellow-800 p-3 rounded-lg mb-4">
                    Peta gagal dimuat. Periksa API Key dan koneksi internet.
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-medium mb-2">Lintang</label>
                        <input id="lintang" type="number" step="any"
                            name="lintang"
                            value="{{ old('lintang', $toko->lintang) }}"
                            class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">Bujur</label>
                        <input id="bujur" type="number" step="any"
                            name="bujur"
                            value="{{ old('bujur', $toko->bujur) }}"
                            class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">Zoom</label>
                        <input id="zoom" type="number"
                            name="zoom"
                            value="{{ old('zoom', $toko->zoom) }}"
                            min="3" max="21"
                            class="w-full border rounded-lg p-3" required>
                    </div>
                </div>

                <button type="submit"
                    class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                    Simpan Pengaturan
                </button>
            </form>
        </div>
   </main>

<script>
    window.MAPS_MAP_ID = @json(config('maps.map_id'));
</script>

<script src="{{ asset('back_office/js/peta-pengaturan.js') }}"></script>

@if(config('maps.kunci'))
    <script
        async
        src="https://maps.googleapis.com/maps/api/js?key={{ config('maps.kunci') }}&callback=initPetaToko&v=weekly">
    </script>
@else
    <script>
        document.getElementById('peta-gagal').classList.remove('hidden');
        document.getElementById('peta-toko').innerHTML =
            'Google Maps API Key belum diatur.';
    </script>
@endif

</body>
</html>
