<?php

namespace App\Http\Controllers;

use App\Models\PengaturanToko;

class KontakController extends Controller
{
    public function index()
    {
        $toko = PengaturanToko::utama();

        return view('user_front.kontak', compact('toko'));
    }
}
