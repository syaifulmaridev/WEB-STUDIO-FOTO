<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Testimoni;

class HomeController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        $testimonis = Testimoni::all();

        return view('pengguna.home', compact('layanans', 'testimonis'));
    }

    public function layanan()
{
    $layanans = Layanan::all();
    return view('pengguna.layanan', compact('layanans'));
}
}
