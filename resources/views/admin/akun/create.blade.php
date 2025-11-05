@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Tambah Akun</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 dark:bg-red-800 dark:text-white p-3 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.akun.store') }}" method="POST" class="space-y-4 bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf
        <div>
            <label for="name" class="block font-semibold text-gray-800 dark:text-gray-200">Nama</label>
            <input type="text" name="name" id="name" class="w-full border px-4 py-2 rounded dark:bg-gray-700 dark:text-white" required>
        </div>
        <div>
            <label for="email" class="block font-semibold text-gray-800 dark:text-gray-200">Email</label>
            <input type="email" name="email" id="email" class="w-full border px-4 py-2 rounded dark:bg-gray-700 dark:text-white" required>
        </div>
        <div>
            <label for="password" class="block font-semibold text-gray-800 dark:text-gray-200">Password</label>
            <input type="password" name="password" id="password" class="w-full border px-4 py-2 rounded dark:bg-gray-700 dark:text-white" required>
        </div>
        <div>
            <label for="role" class="block font-semibold text-gray-800 dark:text-gray-200">Role</label>
            <select name="role" id="role" class="w-full border px-4 py-2 rounded dark:bg-gray-700 dark:text-white" required>
                <option value="" disabled selected>Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="fotografer">Fotografer</option>
                <option value="pengguna">Pengguna</option>
            </select>
        </div>
        <div class="flex justify-between">
            <a href="{{ route('admin.akun.index') }}" class="text-gray-600 dark:text-gray-300 hover:underline">Kembali</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
