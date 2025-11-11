<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <div class="max-w-5xl mx-auto mt-10 bg-gray-800 text-white rounded-2xl shadow-xl p-8 space-y-10 transition-all">

    <h2 class="text-3xl font-extrabold text-center mb-8 text-white">Profil Lengkap</h2>

    {{-- ✅ Pesan sukses --}}
    @if(session('success'))
      <div class="bg-green-600 text-white px-4 py-3 rounded-md mb-6 text-center shadow">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="mb-6">
  @csrf
  @method('PUT')
  <div class="flex items-center space-x-4">
    @if(auth()->user()->profile_photo)
      <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" 
           alt="Foto Profil" 
           class="w-20 h-20 rounded-full object-cover border">
    @else
      <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" 
           alt="Avatar" 
           class="w-20 h-20 rounded-full object-cover border">
    @endif

    <div>
      <label class="block mb-2 text-sm font-medium text-gray-700">Ganti Foto Profil</label>
      <input type="file" name="profile_photo" class="border p-2 rounded w-full text-sm">
      <button type="submit" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Upload
      </button>
    </div>
  </div>
</form>

    {{-- ===================================================== --}}
    {{-- Bagian 1: Informasi Akun --}}
    {{-- ===================================================== --}}
    <section class="border-b border-gray-700 pb-6">
      <h3 class="text-2xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa-solid fa-user-circle text-blue-400"></i> Informasi Akun
      </h3>

      <div class="bg-gray-700 p-6 rounded-lg space-y-3">
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <a href="{{ route('profile.edit') }}" 
           class="inline-block mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
           Edit Akun
        </a>
      </div>
    </section>

    {{-- ===================================================== --}}
    {{-- Bagian 2: Tentang Saya (from about.blade.php) --}}
    {{-- ===================================================== --}}
    <section class="border-b border-gray-700 pb-6">
      <h3 class="text-2xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa-solid fa-id-card text-pink-400"></i> Tentang Saya
      </h3>

      @if($about)
        <div class="bg-gray-700 p-6 rounded-lg space-y-3">
          <p><strong>Nama Lengkap:</strong> {{ $about->full_name }}</p>
          <p><strong>Bio:</strong> {{ $about->bio }}</p>
          <p><strong>Keahlian:</strong> {{ $about->skills }}</p>
          @if($about->website)
            <p><strong>Website:</strong>
              <a href="{{ $about->website }}" target="_blank" class="text-indigo-400 underline">
                {{ $about->website }}
              </a>
            </p>
          @endif
          @if($about->linkedin)
            <p><strong>LinkedIn:</strong>
              <a href="{{ $about->linkedin }}" target="_blank" class="text-indigo-400 underline">
                {{ $about->linkedin }}
              </a>
            </p>
          @endif

          <a href="{{ route('about.index') }}" 
             class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
             Edit Tentang Saya
          </a>
        </div>
      @else
        <p class="text-gray-400 italic">Belum ada data tentang diri Anda.</p>
      @endif
    </section>

    {{-- ===================================================== --}}
    {{-- Bagian 3: Kontak (from contact.blade.php) --}}
    {{-- ===================================================== --}}
    <section>
      <h3 class="text-2xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa-solid fa-address-book text-green-400"></i> Kontak
      </h3>

      @if($contact)
        <div class="bg-gray-700 p-6 rounded-lg">
          <div class="flex flex-wrap gap-6 justify-center">
            @if($contact->whatsapp)
              <a href="{{ $contact->whatsapp }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-whatsapp text-green-500 text-4xl"></i>
              </a>
            @endif
            @if($contact->instagram)
              <a href="{{ $contact->instagram }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-instagram text-pink-500 text-4xl"></i>
              </a>
            @endif
            @if($contact->twitter)
              <a href="{{ $contact->twitter }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-twitter text-sky-500 text-4xl"></i>
              </a>
            @endif
            @if($contact->tiktok)
              <a href="{{ $contact->tiktok }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-tiktok text-white text-4xl"></i>
              </a>
            @endif
            @if($contact->linkedin)
              <a href="{{ $contact->linkedin }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-linkedin text-blue-500 text-4xl"></i>
              </a>
            @endif
            @if($contact->github)
              <a href="{{ $contact->github }}" target="_blank" class="hover:scale-110 transition">
                <i class="fab fa-github text-gray-300 text-4xl"></i>
              </a>
            @endif
          </div>

          <div class="text-center mt-6">
            <a href="{{ route('contact.index') }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
               Edit Kontak
            </a>
          </div>
        </div>
      @else
        <p class="text-gray-400 italic">Belum ada data kontak Anda.</p>
      @endif
    </section>
  </div>

  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</x-layout>
