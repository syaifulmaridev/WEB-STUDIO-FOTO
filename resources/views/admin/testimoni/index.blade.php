@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Kelola Testimoni</h2>

    <a href="{{ route('admin.testimoni.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Testimoni</a>

    <table class="w-full mt-4 border text-gray-800 dark:text-white">
        <thead class="bg-gray-200 dark:bg-gray-700">
            <tr>
                <th class="border px-4 py-2">Foto</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Deskripsi</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800">
            @foreach ($testimonis as $t)
            <tr class="border-b border-gray-300 dark:border-gray-600">
                <td class="border px-4 py-2">
                    <img src="{{ asset('storage/' . $t->foto) }}" alt="{{ $t->nama }}" class="w-6 h-6 rounded-full object-cover">
                </td>
                <td class="border px-4 py-2">{{ $t->nama }}</td>
                <td class="border px-4 py-2">{{ $t->deskripsi }}</td>
                <td class="border px-4 py-2 flex space-x-2">
                    <a href="{{ route('admin.testimoni.edit', $t->id) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.testimoni.destroy', $t->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
