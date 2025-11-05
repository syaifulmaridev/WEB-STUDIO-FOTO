@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Kelola Layanan</h2>

    <a href="{{ route('admin.layanan.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow transition">
        Tambah Layanan
    </a>

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full table-auto text-sm text-left text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 border">Foto</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Deskripsi</th>
                    <th class="px-4 py-2 border">Harga</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800">
                @forelse ($layanans as $layanan)
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-2 border">
                            @if ($layanan->foto)
                                <img src="{{ asset('storage/' . $layanan->foto) }}" alt="Foto" class="w-7 h-7 object-cover rounded shadow">
                            @else
                                <span class="text-gray-400 italic">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 border">{{ $layanan->nama }}</td>
                        <td class="px-4 py-2 border">{{ $layanan->deskripsi }}</td>
                        <td class="px-4 py-2 border">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border space-x-2">
                            <a href="{{ route('admin.layanan.edit', $layanan->id) }}"
                               class="text-blue-600 dark:text-blue-400 hover:underline">
                                Edit
                            </a>
                            <form action="{{ route('admin.layanan.destroy', $layanan->id) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 dark:text-gray-400 py-4">
                            Belum ada data layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
