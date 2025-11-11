<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-2xl mx-auto mt-8 bg-gray-800 text-white p-6 rounded-2xl">
        <h2 class="text-2xl font-semibold mb-4">Tentang Saya</h2>

        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($about)
            <div class="space-y-2">
                <p><strong>Nama Lengkap:</strong> {{ $about->full_name }}</p>
                <p><strong>Bio:</strong> {{ $about->bio }}</p>
                <p><strong>Keahlian:</strong> {{ $about->skills }}</p>
                <p><strong>Website:</strong> 
                    <a href="{{ $about->website }}" class="text-indigo-400" target="_blank">
                        {{ $about->website }}
                    </a>
                </p>
                <p><strong>LinkedIn:</strong> 
                    <a href="{{ $about->linkedin }}" class="text-indigo-400" target="_blank">
                        {{ $about->linkedin }}
                    </a>
                </p>

                <a href="{{ route('about.index') }}" 
                   onclick="document.getElementById('aboutForm').classList.toggle('hidden'); return false;"
                   class="inline-block mt-4 bg-indigo-500 hover:bg-indigo-600 text-white py-2 px-4 rounded">
                   Ubah Profil
                </a>
            </div>
        @endif

        <form id="aboutForm" 
              action="{{ route('about.store') }}" 
              method="POST" 
              class="{{ $about ? 'hidden' : '' }} mt-6 space-y-4">
            @csrf
            <div>
                <label class="block mb-1">Nama Lengkap</label>
                <input type="text" name="full_name" class="w-full p-2 rounded text-black" value="{{ old('full_name', $about->full_name ?? '') }}">
            </div>
            <div>
                <label class="block mb-1">Bio</label>
                <textarea name="bio" class="w-full p-2 rounded text-black">{{ old('bio', $about->bio ?? '') }}</textarea>
            </div>
            <div>
                <label class="block mb-1">Keahlian</label>
                <input type="text" name="skills" class="w-full p-2 rounded text-black" value="{{ old('skills', $about->skills ?? '') }}">
            </div>
            <div>
                <label class="block mb-1">Website</label>
                <input type="url" name="website" class="w-full p-2 rounded text-black" value="{{ old('website', $about->website ?? '') }}">
            </div>
            <div>
                <label class="block mb-1">LinkedIn</label>
                <input type="url" name="linkedin" class="w-full p-2 rounded text-black" value="{{ old('linkedin', $about->linkedin ?? '') }}">
            </div>
            <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">Simpan</button>
        </form>
    </div>
</x-layout>
