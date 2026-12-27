<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\PengaturanToko;
use Illuminate\Http\Request;

class PengaturanTokoController extends Controller
{
    public function edit()
    {
        $toko = PengaturanToko::utama();

        return view('back_office.pengaturan_toko.edit', compact('toko'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'lintang' => ['required', 'numeric', 'between:-11,6'],
            'bujur' => ['required', 'numeric', 'between:95,141'],
            'zoom' => ['required', 'integer', 'between:3,21'],
        ]);

        PengaturanToko::utama()->update($data);

        return redirect()
            ->route('back-office.pengaturan-toko.edit')
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
