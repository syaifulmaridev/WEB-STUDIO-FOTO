<header class="z-10 py-4 bg-white shadow-md dark:bg-gray-800">
  <div class="container flex items-center justify-between h-full px-6 mx-auto text-purple-600 dark:text-purple-300">

    <!-- Tombol hamburger -->
    <button
  class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none"
  @click="toggleSideMenu"
  aria-label="Menu">
  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
    <path fill-rule="evenodd"
          d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
          clip-rule="evenodd" />
  </svg>
</button>

    <!-- Tombol dark mode -->
    <div class="flex items-center ml-auto space-x-6">
      <button class="rounded-md focus:outline-none" @click="toggleTheme" aria-label="Toggle color mode">
        <svg x-show="!dark" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
          <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
        </svg>
        <svg x-show="dark" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1..." clip-rule="evenodd"></path>
        </svg>
      </button>
    </div>

  </div>
</header>
