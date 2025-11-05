<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Layanan;

class PemesananController extends Controller
{
    public function create(Layanan $layanan)
    {
        return view('pengguna.pemesanan.create', compact('layanan'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan' => 'required|string|max:255',
            'tanggal_pemesanan' => 'required|date',
        ]);

        // Simpan ke DB
        Pemesanan::create([
            'nama_pemesan' => $request->nama_pemesan,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'layanan' => $request->layanan,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
            'status' => 'pending',
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('pengguna.home')->with('success', 'Pemesanan berhasil dikirim.');
    }
}
