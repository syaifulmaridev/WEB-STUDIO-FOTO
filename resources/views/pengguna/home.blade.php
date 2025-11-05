@extends('layouts.pengguna.app')

@section('content')
<!-- Hero Section -->
<section class="w-full min-h-screen bg-cover bg-center bg-no-repeat relative m-0 p-0" style="background-image: url('{{ asset('assets/img/Studio-foto.jpg') }}')">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-center text-white text-center px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Selamat Datang di X1 Studio</h1>
        <p class="text-lg md:text-xl">Kami menyediakan layanan foto terbaik dan terpercaya.</p>
    </div>
</section>

<!-- Layanan Dinamis -->
<section id="layanan" class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Layanan Kami</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach ($layanans as $layanan)
        <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition">
            @if ($layanan->foto)
                <img src="{{ asset('storage/' . $layanan->foto) }}" alt="{{ $layanan->nama }}" class="w-full h-65 object-cover rounded mb-4">
            @endif

            <h3 class="text-xl font-bold text-blue-600 mb-2">{{ $layanan->nama }}</h3>
            <p class="text-gray-600">{{ $layanan->deskripsi }}</p>
            <p class="text-blue-800 font-semibold mt-3">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>

            <!-- Tombol Pesan -->
            @if (auth()->check() && auth()->user()->role === 'pengguna')
    <a href="{{ route('pengguna.pemesanan.create', ['layanan' => $layanan->id]) }}"
       class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Pesan Sekarang
    </a>
@else
    <a href="{{ route('login') }}"
       class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
        Login untuk Memesan
    </a>
@endif

        </div>
        @endforeach
    </div>
</section>

<!-- Testimoni Dinamis -->
<section id="testimoni" class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Apa Kata Mereka?</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach ($testimonis as $t)
        <div class="bg-white rounded shadow p-6 text-center">
            <img src="{{ asset('storage/' . $t->foto) }}" alt="{{ $t->nama }}" class="h-20 w-20 rounded-full mx-auto mb-4 object-cover">
            <p class="font-bold text-gray-800">{{ $t->nama }}</p>
            <p class="italic text-gray-600">"{{ $t->deskripsi }}"</p>
        </div>
        @endforeach
    </div>
</section>
@endsection
