<!DOCTYPE html>
<html lang="en" x-data="{ showPassword: false, showConfirm: false }" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <title>Register - X1 Studio</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <div class="flex justify-center mb-4">
        <img src="{{ asset('assets/img/logox1.png') }}" alt="Logo X1 Studio" class="w-16 h-16">
    </div>
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Register Akun</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                @foreach ($errors->all() as $error)
                    <p>- {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama</label>
                <input type="text" name="name" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
            </div>

            <div class="mb-4 relative">
                <label class="block mb-1 font-semibold">Password</label>
                <input :type="showPassword ? 'text' : 'password'" name="password"
                       class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
                <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-3 top-9 text-sm text-gray-600">
                    <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'"></span>
                </button>
            </div>

            <div class="mb-6 relative">
                <label class="block mb-1 font-semibold">Konfirmasi Password</label>
                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation"
                       class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-3 top-9 text-sm text-gray-600">
                    <span x-text="showConfirm ? 'Sembunyikan' : 'Lihat'"></span>
                </button>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-green-700 transition duration-200">
                Daftar
            </button>
        </form>

        <p class="text-sm text-center mt-4 text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login di sini</a>
        </p>
    </div>

</body>
</html>
