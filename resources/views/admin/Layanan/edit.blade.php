@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Edit Layanan</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 dark:bg-red-300 dark:text-red-900 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block font-semibold text-gray-700 dark:text-gray-200">Nama Layanan</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $layanan->nama) }}"
                   class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white" required>
        </div>

        <div>
            <label for="deskripsi" class="block font-semibold text-gray-700 dark:text-gray-200">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3"
                      class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                      required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="harga" class="block font-semibold text-gray-700 dark:text-gray-200">Harga</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga', $layanan->harga) }}"
                   class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white" required>
        </div>

        <div>
            <label for="foto" class="block font-semibold text-gray-700 dark:text-gray-200">Foto (Opsional)</label>
            <input type="file" name="foto" id="foto"
                   class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                   accept="image/*">

            @if ($layanan->foto)
                <div class="mt-2">
                    <p class="text-sm text-gray-600 dark:text-gray-300">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $layanan->foto) }}" alt="Foto Layanan" class="w-40 h-auto mt-1 rounded shadow">
                </div>
            @endif
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                Update
            </button>
            <a href="{{ route('admin.layanan.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
