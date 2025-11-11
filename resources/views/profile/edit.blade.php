<x-layout>
  <x-slot:title>Edit Profil</x-slot:title>

  <div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Edit Profil</h2>

    <form method="POST" action="{{ route('profile.update') }}">
      @csrf
      <div class="mb-4">
        <label class="block text-gray-700 dark:text-gray-300 mb-2">Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}"
               class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2">
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 dark:text-gray-300 mb-2">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}"
               class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2">
      </div>

      <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg">
          Simpan
        </button>
      </div>
    </form>
  </div>
</x-layout>
