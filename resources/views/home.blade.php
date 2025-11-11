<x-layout>
  <x-slot:title>Beranda</x-slot:title>

  <!-- Header -->
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Postingan Kamu</h2>

    <div class="flex items-center space-x-3">
      <!-- Tombol Ubah Tampilan -->
      <button id="toggleViewBtn"
        class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white px-3 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
        <i class="fas fa-th-large"></i> Tampilan Card
      </button>

      <!-- Tombol Tambah Blog -->
      <a href="{{ route('posts.create') }}"
         class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
        <i class="fas fa-plus"></i> Tambah Blog
      </a>
    </div>
  </div>

  <!-- Jika tidak ada postingan -->
  @if($posts->isEmpty())
    <p class="text-gray-500 dark:text-gray-400">Kamu belum memiliki postingan.</p>
  @else
  <!-- =================== CARD VIEW =================== -->
  <div id="postsContainer" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @foreach($posts as $post)
      <article x-data="{ open: false }"
               class="relative bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">

        <!-- Gambar -->
        <img src="{{ $post->imageUrl }}" alt="{{ $post->judul }}" class="w-full h-48 object-cover">

        <!-- Konten -->
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $post->judul }}</h3>
          <p class="text-gray-600 dark:text-gray-300 mt-2">{{ Str::limit(strip_tags($post->content), 100) }}</p>
        </div>

        <!-- Tombol tiga titik -->
        <div class="absolute top-3 right-3">
          <button @click="open = !open" class="text-gray-600 dark:text-gray-300 hover:text-gray-900">
            <i class="fas fa-ellipsis-v"></i>
          </button>

          <!-- Dropdown -->
          <div x-show="open" @click.away="open = false"
               class="absolute right-0 mt-2 w-36 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-md shadow-lg z-50">
            <a href="{{ route('posts.show', $post->id) }}"
               class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
              <i class="fas fa-eye mr-2"></i> Detail
            </a>
            <a href="{{ route('posts.edit', $post->id) }}"
               class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
              <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus postingan ini?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="w-full text-left px-4 py-2 hover:bg-red-100 dark:hover:bg-red-600 text-red-600 dark:text-red-400">
                <i class="fas fa-trash mr-2"></i> Hapus
              </button>
            </form>
          </div>
        </div>

      </article>
    @endforeach
  </div>

  <!-- =================== TABLE VIEW =================== -->
  <div id="tableView" class="hidden overflow-x-auto mt-8">
    <table class="w-full border-collapse rounded-lg overflow-hidden">
      <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
        <tr>
          <th class="px-4 py-2 text-left">Judul</th>
          <th class="px-4 py-2 text-left">Isi</th>
          <th class="px-4 py-2 text-left">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($posts as $post)
          <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
            <td class="px-4 py-2 font-medium">{{ $post->judul }}</td>
            <td class="px-4 py-2">{{ Str::limit(strip_tags($post->content), 80) }}</td>
            <td class="px-4 py-2">
              <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="text-gray-600 dark:text-gray-300 hover:text-gray-900">
                  <i class="fas fa-ellipsis-v"></i>
                </button>

                <div x-show="open" @click.away="open = false"
                     class="absolute right-0 mt-2 w-36 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-md shadow-lg z-50">
                  <a href="{{ route('posts.show', $post->id) }}"
                     class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                    <i class="fas fa-eye mr-2"></i> Detail
                  </a>
                  <a href="{{ route('posts.edit', $post->id) }}"
                     class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                    <i class="fas fa-edit mr-2"></i> Edit
                  </a>
                  <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus postingan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full text-left px-4 py-2 hover:bg-red-100 dark:hover:bg-red-600 text-red-600 dark:text-red-400">
                      <i class="fas fa-trash mr-2"></i> Hapus
                    </button>
                  </form>
                </div>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @endif

  <!-- =================== SCRIPT =================== -->
  <script>
    const toggleBtn = document.getElementById('toggleViewBtn');
    const cardView = document.getElementById('postsContainer');
    const tableView = document.getElementById('tableView');
    let isCard = true;

    toggleBtn.addEventListener('click', () => {
      isCard = !isCard;
      if (isCard) {
        cardView.classList.remove('hidden');
        tableView.classList.add('hidden');
        toggleBtn.innerHTML = '<i class="fas fa-th-large"></i> Tampilan Card';
      } else {
        cardView.classList.add('hidden');
        tableView.classList.remove('hidden');
        toggleBtn.innerHTML = '<i class="fas fa-table"></i> Tampilan Tabel';
      }
    });
  </script>

  <!-- CDN -->
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</x-layout>
