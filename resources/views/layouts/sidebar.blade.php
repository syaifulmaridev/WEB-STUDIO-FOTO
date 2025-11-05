<aside class="z-20 hidden w-64 overflow-y-auto bg-white dark:bg-gray-800 md:block flex-shrink-0">
  <div class="py-4 text-gray-500 dark:text-gray-400">

  <a href="#" class="flex items-center ml-6 text-lg font-bold text-gray-800 dark:text-gray-200">
   <img src="{{ asset('assets/img/logox1.png') }}" alt="Logo" class="h-8 w-8 object-cover">
    X1 Studio
  </a>

    <ul class="mt-6">
      <li class="relative px-6 py-3">
        <a class="inline-flex items-center w-full text-sm font-semibold text-gray-800 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 dark:text-gray-100" href="{{ route('admin.dashboard') }}">
          <span class="ml-4">Dashboard</span>
        </a>
      </li>
      <li class="relative px-6 py-3">
        <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('admin.akun.index') }}">
          <span class="ml-4">Kelola Akun</span>
        </a>
      </li>
      <li class="relative px-6 py-3">
        <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('admin.pemesanan.index') }}">
          <span class="ml-4">Kelola Pemesanan</span>
        </a>
      </li>
      <li class="relative px-6 py-3">
        <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('admin.layanan.index') }}">
          <span class="ml-4">Kelola Layanan</span>
        </a>
      </li>
      <li class="relative px-6 py-3">
        <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200" href="{{ route('admin.testimoni.index') }}">
          <span class="ml-4">Kelola Testimoni</span>
        </a>
      </li>

      <!-- Logout -->
      <li class="relative px-6 py-3 mt-6">
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="inline-flex items-center w-full text-sm font-semibold text-red-600 hover:text-red-800 transition-colors duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M17 16l4-4m0 0l-4-4m4 4H7" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M3 12H17" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Logout
          </button>
        </form>
      </li>
    </ul>
  </div>
</aside>
