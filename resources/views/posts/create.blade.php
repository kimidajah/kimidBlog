<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <div x-data="{ step: 1 }" class="max-w-2xl mx-auto mt-10 bg-gray-800 p-6 rounded-xl text-white">
    <h2 class="text-2xl font-semibold mb-4">Buat Postingan Baru</h2>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      {{-- Step 1: Judul dan Kategori --}}
      <div x-show="step === 1">
        <label class="block mb-2">Judul</label>
        <input type="text" name="judul" x-model="$refs.judul.value"
               x-ref="judul"
               @input="$refs.slug.value = $refs.judul.value.toLowerCase().replace(/\s+/g, '-')"
               class="w-full text-black p-2 rounded" placeholder="Masukkan judul..." required>

        <label class="block mt-4 mb-2">Slug</label>
        <input type="text" name="slug" x-ref="slug" class="w-full text-black p-2 rounded bg-gray-200" readonly>

        <label class="block mt-4 mb-2">Kategori</label>
        <select name="category_id" class="w-full text-black p-2 rounded" required>
          <option value="">Pilih kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>

        <button type="button" @click="step = 2"
                class="mt-6 bg-blue-600 hover:bg-blue-700 py-2 px-4 rounded">
          Next
        </button>
      </div>

      {{-- Step 2: Konten --}}
      <div x-show="step === 2" x-cloak>
        <label class="block mb-2">Konten</label>
        <textarea name="content" rows="6" class="w-full text-black p-2 rounded" placeholder="Tulis konten di sini..." required></textarea>

        <div class="flex justify-between mt-6">
          <button type="button" @click="step = 1" class="bg-gray-600 py-2 px-4 rounded">Kembali</button>
          <button type="button" @click="step = 3" class="bg-blue-600 py-2 px-4 rounded">Next</button>
        </div>
      </div>

      {{-- Step 3: Upload Gambar --}}
      <div x-show="step === 3" x-cloak>
        <label class="block mb-2">Upload Gambar (Opsional)</label>
        <input type="file" name="image" accept="image/*" class="w-full text-black p-2 rounded bg-gray-100">

        <div class="flex justify-between mt-6">
          <button type="button" @click="step = 2" class="bg-gray-600 py-2 px-4 rounded">Kembali</button>
          <button type="submit" class="bg-green-600 hover:bg-green-700 py-2 px-4 rounded">Selesai</button>
        </div>
      </div>
    </form>
  </div>
</x-layout>
