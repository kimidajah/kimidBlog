<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <div class="max-w-sm mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-4 text-center text-gray-900 dark:text-white">Login</h2>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-4">
        <label class="block text-gray-700 dark:text-gray-300 mb-2">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2">
        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 dark:text-gray-300 mb-2">Password</label>
        <input type="password" name="password"
               class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2">
        @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
      </div>

      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg">
        Login
      </button>
    </form>
  </div>
</x-layout>
