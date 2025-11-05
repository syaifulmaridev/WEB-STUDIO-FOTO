@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Kelola Pemesanan</h1>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('admin.pemesanan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            + Tambah Pemesanan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto bg-white dark:bg-gray-800 text-sm text-left text-gray-800 dark:text-white border border-gray-300 dark:border-gray-600">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 uppercase">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">No HP</th>
                    <th class="px-4 py-3">Layanan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesanans as $p)
                    <tr class="border-b border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-2">{{ $p->nama_pemesan }}</td>
                        <td class="px-4 py-2">{{ $p->email }}</td>
                        <td class="px-4 py-2">{{ $p->no_hp }}</td>
                        <td class="px-4 py-2">{{ $p->layanan }}</td>
                        <td class="px-4 py-2">{{ $p->tanggal_pemesanan }}</td>
                        <td class="px-4 py-2 capitalize">
                            @if($p->status == 'proses')
                                <span class="bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100 px-2 py-1 rounded text-xs">Proses</span>
                            @else
                                <span class="bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100 px-2 py-1 rounded text-xs">Selesai</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('admin.pemesanan.edit', $p->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">Edit</a>
                            <form action="{{ route('admin.pemesanan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:underline text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada data pemesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
