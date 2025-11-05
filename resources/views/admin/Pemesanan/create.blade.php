@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 shadow rounded">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Tambah Pemesanan</h2>
    <form action="{{ route('admin.pemesanan.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" class="w-full px-4 py-2 border rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Email</label>
            <input type="email" name="email" class="w-full px-4 py-2 border rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white">
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">No HP</label>
            <input type="text" name="no_hp" class="w-full px-4 py-2 border rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Layanan</label>
            <input type="text" name="layanan" class="w-full px-4 py-2 border rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Tanggal Pemesanan</label>
            <input type="date" name="tanggal_pemesanan" class="w-full px-4 py-2 border rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white" required>
        </div>
        <div class="flex justify-between">
            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" type="submit">Simpan</button>
            <a href="{{ route('admin.pemesanan.index') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-700">Kembali</a>
        </div>
    </form>
</div>
@endsection

