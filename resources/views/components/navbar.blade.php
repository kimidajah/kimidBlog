<!-- resources/views/components/navbar.blade.php -->
<nav 
  class="bg-gray-800 text-white p-4 flex justify-between items-center"
  x-data="{ sidebarOpen: true }"
>
  <div class="flex items-center">
    <!-- Tombol Toggle Sidebar -->
    <button 
      @click="sidebarOpen = !sidebarOpen"
      class="mr-4 bg-gray-700 hover:bg-gray-600 text-white p-2 rounded-full focus:outline-none"
    >
      <i class="fas fa-bars"></i>
    </button>

    <div class="text-xl font-semibold pl-7">Blog</div>
  </div>
  @auth
  <div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
    @if(auth()->user()->profile_photo)
      <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" 
           alt="Profile" 
           class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">
    @else
      <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" 
           alt="Avatar" 
           class="w-10 h-10 rounded-full object-cover border-2 border-gray-300">
    @endif
      <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
    </button>

    <!-- DROPDOWN -->
    <div 
      x-show="open" 
      @click.away="open = false"
      x-transition
      class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-lg shadow-lg overflow-hidden z-50"
    >
      <a href="{{ route('profile.show') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">Profil</a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">Logout</button>
      </form>
    </div>
  </div>
  @endauth

  @guest
    <a href="{{ route('login') }}" class="text-sm bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md">Login</a>
  @endguest
</nav>
