<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Dashboard' }}</title>
  @vite('resources/css/app.css')
  <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100 flex" x-data="{ sidebarOpen: true }">

  {{-- Tombol Toggle Sidebar (mobile / top-left) --}}
<!-- Tombol Toggle Sidebar -->
<div class="absolute top-4 left-4 z-50 group">
  <button 
    @click="sidebarOpen = !sidebarOpen"
    class="bg-gray-800 text-white p-2 rounded-full focus:outline-none hover:bg-gray-700 transition"
  >
    <template x-if="sidebarOpen">
      <span class="text-xl">⟨</span> <!-- Icon Tutup -->
    </template>
    <template x-if="!sidebarOpen">
      <span class="text-xl">☰</span> <!-- Icon Buka -->
    </template>
  </button>

  <!-- Tooltip -->
  <div 
    class="absolute left-12 top-1/2 -translate-y-1/2 bg-gray-800 text-white text-sm rounded-md px-2 py-1 opacity-0 group-hover:opacity-100 transition pointer-events-none whitespace-nowrap"
  >
    <template x-if="sidebarOpen">
      <span>Tutup Sidebar</span>
    </template>
    <template x-if="!sidebarOpen">
      <span>Buka Sidebar</span>
    </template>
  </div>
</div>


  {{-- Sidebar --}}
  <div
    x-show="sidebarOpen"
    x-transition
    class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white shadow-lg overflow-y-auto z-40"
  >
    <x-sidebar />
  </div>

  {{-- Main Content --}}
  <div class="flex-1" :class="{ 'ml-64': sidebarOpen, 'ml-0': !sidebarOpen }" x-transition>
    {{-- Navbar --}}
    <x-navbar />

    {{-- Content --}}
    <main class="p-8 mt-6">
      {{ $slot }}
    </main>
  </div>

</body>
</html>
