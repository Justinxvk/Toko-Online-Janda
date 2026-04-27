<?php

namespace App\Http\Controllers;
use illuminate\Http\Request;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        return view('backend.v_beranda.index, [
            'judul' => 'Halaman Beranda',
        ]);
    }
}
