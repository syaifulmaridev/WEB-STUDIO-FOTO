<nav class="bg-white shadow-md" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between w-full">


        <div class="w-full pl-4 pr-4 py-4 flex items-center justify-between">

        <a href="{{ url('/') }}" class="flex items-center space-x-2">
            <img src="{{ asset('assets/img/logox1.png') }}" alt="Logo" class="h-8 w-8 object-cover">
            <span class="text-xl font-bold text-gray-900">X1 Studio</span>
        </a>

            <!-- Menu -->
            <ul class="hidden md:flex space-x-6 font-medium text-gray-700">
                <li><a href="{{ url('/') }}" class="hover:text-blue-600">Home</a></li>
                <li><a href="#layanan" class="hover:text-blue-600">Layanan</a></li>
                <li><a href="#testimoni" class="hover:text-blue-600">Testimoni</a></li>
            </ul>
        </div>

        <!-- Kanan: Login/Register atau Profil Dropdown -->
<div class="hidden md:flex space-x-4 font-medium text-gray-700 items-center">
    @auth
        <!-- Dropdown Profil -->
       <div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center space-x-2 hover:text-blue-600 focus:outline-none">
        @if (Auth::user()->foto)
            <!-- Jika ada foto -->
            <img src="{{ asset('storage/user/' . Auth::user()->foto) }}"
                 alt="Profile" class="w-8 h-8 rounded-full object-cover border border-gray-300">
        @else
            <!-- Jika tidak ada foto: tampilkan inisial -->
            <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        @endif

        <span>{{ Auth::user()->name }}</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" @click.outside="open = false"
         class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-2 z-50 dark:bg-gray-700">
        <a href="{{ route('pengguna.home') }}"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-600">Profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-red-400">
                Logout
            </button>
        </form>
    </div>
</div>
@endauth

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" class="md:hidden px-4 pb-4" x-transition>
        <ul class="space-y-2 font-medium text-gray-700">
            <li><a href="{{ url('/') }}" class="block hover:text-blue-600">Home</a></li>
            <li><a href="#layanan" class="block hover:text-blue-600">Layanan</a></li>
            <li><a href="#testimoni" class="block hover:text-blue-600">Testimoni</a></li>
            <li><a href="{{ route('login') }}" class="block hover:text-blue-600">Login</a></li>
            <li><a href="{{ route('register') }}" class="block hover:text-blue-600">Register</a></li>
        </ul>
    </div>
</nav>
