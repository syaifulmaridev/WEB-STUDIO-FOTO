<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Layanan - X1 Studio</title>
    <link rel="stylesheet" href="{{ asset('assets/css/tailwind.output.css') }}">
</head>
<body class="bg-gray-100 dark:bg-gray-900">

    <!-- Wrapper -->
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-16 sm:px-6 lg:px-8" >
        
      
        <!-- Form -->
        <form action="{{ route('pengguna.pemesanan.store') }}" method="POST"
              class="w-full max-w-xl bg-white dark:bg-gray-800 px-10 py-12 rounded-2xl shadow-lg space-y-6">
            @csrf

            <!-- Judul form -->
            <h2 class="text-2xl font-semibold text-center text-gray-800 dark:text-white mb-4">
                Lengkapi Data Pemesanan
            </h2>

            <!-- Nama Lengkap -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                <input type="text" name="nama_pemesan" required
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Email -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- No HP -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. HP</label>
                <input type="text" name="no_hp" required
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Tanggal -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Pemotretan</label>
                <input type="date" name="tanggal_pemesanan" required
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Layanan -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Layanan yang Dipilih</label>
                <input type="text" name="layanan" value="{{ $layanan->nama }}" readonly
                       class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg cursor-not-allowed">
            </div>

            <!-- Tombol -->
         <div class="text-center mt-6">
    <button type="submit"
        class="px-6 py-3 sm:px-8 sm:py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
        Pesan Sekarang
    </button>
</div>

        </form>
    </div>

</body>
</html>
