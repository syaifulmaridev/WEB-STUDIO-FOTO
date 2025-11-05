@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Kelola Akun</h2>

    <a href="{{ route('admin.akun.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tambah Akun</a>

    <table class="w-full mt-4 border-collapse text-gray-800 dark:text-white">
        <thead class="bg-gray-200 dark:bg-gray-700">
            <tr>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Role</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800">
            @foreach($users as $akun)
                <tr class="border-b border-gray-300 dark:border-gray-600">
                    <td class="px-4 py-2">{{ $akun->name }}</td>
                    <td class="px-4 py-2">{{ $akun->email }}</td>
                    <td class="px-4 py-2 capitalize">{{ $akun->role }}</td>
                    <td class="px-4 py-2 flex space-x-2">
                        <a href="{{ route('admin.akun.edit', $akun->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline">Edit</a>
                        <form action="{{ route('admin.akun.destroy', $akun->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
