@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Tambah Akun</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.akun.store') }}" method="POST" class="space-y-4 bg-white dark:bg-gray-900 p-6 rounded shadow-md">
        @csrf
        <div>
            <label for="name" class="block font-medium text-gray-700 dark:text-gray-300">Nama</label>
            <input type="text" name="name" id="name" class="w-full border px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-800 dark:text-white" required>
        </div>

        <div>
            <label for="email" class="block font-medium text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" id="email" class="w-full border px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-800 dark:text-white" required>
        </div>

        <div>
            <label for="password" class="block font-medium text-gray-700 dark:text-gray-300">Password</label>
            <input type="password" name="password" id="password" class="w-full border px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-800 dark:text-white" required>
        </div>

        <div>
            <label for="role" class="block font-medium text-gray-700 dark:text-gray-300">Role</label>
            <select name="role" id="role" class="w-full border px-4 py-2 rounded dark:bg-gray-800 dark:text-white" required>
                <option value="admin">Admin</option>
                <option value="fotografer">Fotografer</option>
                <option value="pengguna">Pengguna</option>
            </select>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.akun.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
        </div>
    </form>
</div>
@endsection
