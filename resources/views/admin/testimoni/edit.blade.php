@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Edit Testimoni</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 dark:bg-red-300 dark:text-red-900 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.testimoni.update', $testimoni->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block font-semibold text-gray-700 dark:text-gray-200">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ $testimoni->nama }}"
                   class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white" required>
        </div>

        <div>
            <label for="deskripsi" class="block font-semibold text-gray-700 dark:text-gray-200">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3"
                      class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                      required>{{ $testimoni->deskripsi }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 dark:text-gray-200">Foto Sekarang</label>
            <img src="{{ asset('storage/testimoni/' . $testimoni->foto) }}" alt="Foto Testimoni" class="w-32 h-32 rounded mb-2">
        </div>

        <div>
            <label for="foto" class="block font-semibold text-gray-700 dark:text-gray-200">Ganti Foto</label>
            <input type="file" name="foto" id="foto"
                   class="w-full border px-4 py-2 rounded bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                   accept="image/*">
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                Update
            </button>
            <a href="{{ route('admin.testimoni.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
