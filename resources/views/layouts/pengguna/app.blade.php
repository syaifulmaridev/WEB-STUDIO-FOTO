<!DOCTYPE html>
<html lang="en" x-data="{ mobileMenuOpen: false }" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <title>X1 Studio - Pengguna</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-white text-gray-800">

    {{-- Navbar --}}
    @include('layouts.pengguna.navbar')

    {{-- Content --}}
    <main class="min-h-screen py-6 px-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.pengguna.footer')

</body>
</html>
