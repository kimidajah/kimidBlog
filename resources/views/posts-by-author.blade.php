<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="min-h-screen bg-gray-900 text-gray-100 py-10 px-4">
        <h1 class="text-3xl font-bold text-center mb-10 text-blue-400">
            Semua Post oleh {{ $user->name }}
        </h1>

        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($posts as $post)
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-blue-300 mb-2">{{ $post->judul }}</h3>
                    <p class="text-sm text-gray-400 mb-6">
                        By {{ $post->author }} 
                        • {{ \Carbon\Carbon::parse($post->tanggal)->diffForHumans() }}
                        • <span class="text-blue-400">{{ $post->category->name ?? 'Tidak ada kategori' }}</span>
                    </p>
                    <p class="text-gray-300">{{ \Illuminate\Support\Str::limit($post->content, 120, '...') }}</p>
                    <a href="{{ url('/posts/' . $post->slug) }}" class="block mt-3 text-blue-400 hover:underline">
                        Read More »
                    </a>
                </div>
            @empty
                <p class="text-center text-gray-400">Belum ada posting dari {{ $user->name }}.</p>
            @endforelse
        </div>
    </div>
</x-layout>
