<aside 
  id="sidebar"
  class="w-64 bg-gray-900 text-white h-screen p-6 space-y-6 fixed top-0 left-0 transition-all duration-300 ease-in-out z-40"
  x-data="{ open: true }"
  :class="{ '-translate-x-full': !open }"
>
  <!-- Tombol Tutup -->
  <button 
    @click="open = !open"
    class="absolute top-4 right-4 text-gray-300 hover:text-white focus:outline-none"
  >
    <i class="fas fa-times text-2xl"></i>
  </button>

<div class="text-2xl font-bold mb-4 pl-7">Menu</div>

  <nav class="flex flex-col space-y-3">
    @auth
      <a href="{{ route('home') }}" class="hover:bg-gray-700 rounded-lg px-3 py-2 flex items-center gap-2">
        🏠 <span>Home</span>
      </a>
    @endauth

    <a href="{{ route('posts.index') }}" class="hover:bg-gray-700 rounded-lg px-3 py-2 flex items-center gap-2">
      📝 <span>Postingan</span>
    </a>
  </nav>
</aside>
