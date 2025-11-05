<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;

class PemesananController extends Controller
{
     public function index()
    {
        $pemesanans = Pemesanan::all();
        return view('admin.pemesanan.index', compact('pemesanans'));
    }

    public function create()
    {
        return view('admin.pemesanan.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_pemesan' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
        'layanan' => 'required',
        'tanggal_pemesanan' => 'required|date',
    ]);

    Pemesanan::create([
        'nama_pemesan' => $request->nama_pemesan,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'layanan' => $request->layanan,
        'tanggal_pemesanan' => $request->tanggal_pemesanan,
        'status' => 'pending',
    ]);

    return redirect()->route('admin.pemesanan.index')->with('success', 'Pemesanan berhasil ditambahkan.');
}
    public function edit(Pemesanan $pemesanan)
    {
        return view('admin.pemesanan.edit', compact('pemesanan'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
{
    $request->validate([
        'nama_pemesan' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
        'layanan' => 'required',
        'tanggal_pemesanan' => 'required|date',
        'status' => 'required|in:pending,proses,selesai'
    ]);

    $pemesanan->update([
        'nama_pemesan' => $request->nama_pemesan,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'layanan' => $request->layanan,
        'tanggal_pemesanan' => $request->tanggal_pemesanan,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.pemesanan.index')->with('success', 'Pemesanan berhasil diperbarui.');
}


    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();
        return redirect()->route('admin.pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}
