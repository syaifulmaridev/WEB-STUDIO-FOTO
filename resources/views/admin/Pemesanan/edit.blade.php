@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md mt-6">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Edit Pemesanan</h2>

    <form action="{{ route('admin.pemesanan.update', $pemesanan->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600" value="{{ $pemesanan->nama_pemesan }}" required>
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600" value="{{ $pemesanan->email }}">
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">No HP</label>
            <input type="text" name="no_hp" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600" value="{{ $pemesanan->no_hp }}" required>
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Layanan</label>
            <input type="text" name="layanan" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600" value="{{ $pemesanan->layanan }}" required>
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Tanggal Pemesanan</label>
            <input type="date" name="tanggal_pemesanan" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600" value="{{ $pemesanan->tanggal_pemesanan }}" required>
        </div>

        <div>
            <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600">
                <option value="proses" {{ $pemesanan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $pemesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="flex justify-between items-center pt-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition" type="submit">Update</button>
            <a href="{{ route('admin.pemesanan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-black px-5 py-2 rounded-lg shadow transition">Kembali</a>
        </div>
    </form>
</div>
@endsection
