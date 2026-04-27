<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        return view('backend.v_beranda.index, [
            'judul' => 'Halaman Beranda',
        ]);
    }
}
