<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <div class="min-h-screen bg-gray-900 text-gray-100 py-10 px-4">
    <div class="max-w-3xl mx-auto bg-gray-800 rounded-xl shadow-lg overflow-hidden">
      
      <!-- Gambar Unsplash -->
      <img src="{{ $imageUrl }}" alt="Image for {{ $post->judul }}" class="w-full h-64 object-cover"
           class="w-full h-64 object-cover">

      <!-- Konten -->
      <div class="p-8">
        <h1 class="text-3xl font-bold text-blue-400 mb-4">{{ $post->judul }}</h1>
        <p class="text-sm text-gray-400 mb-6">
          By {{ $post->user->name ?? 'Unknown' }} • {{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}
        </p>

        <p class="text-gray-200 leading-relaxed">{{ $post->content }}</p>

        <div class="mt-6">
          <a href="/posts" class="text-blue-400 hover:underline">&laquo; Kembali ke daftar</a>
        </div>
      </div>
    </div>
  </div>
</x-layout>
