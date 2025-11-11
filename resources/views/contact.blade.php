<x-layout>
    <x-slot:title>Contact Page</x-slot:title>

    {{-- 🟣 Simpan state Alpine di wrapper utama --}}
    <div x-data="{ openForm: false }" class="max-w-3xl mx-auto mt-12 text-white">

        <h2 class="text-3xl font-bold mb-6 text-center">Contact Information</h2>

        {{-- ✅ Pesan Sukses --}}
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- ✅ Jika kontak kosong --}}
        @if(!$contact)
            <div class="text-center space-y-4">
                <p class="text-gray-400 text-lg">Kontak anda masih kosong 😅</p>
                <button 
                    @click="openForm = true" 
                    class="bg-indigo-600 hover:bg-indigo-700 px-5 py-2 rounded-lg text-white font-semibold transition">
                    Tambahkan Kontak
                </button>
            </div>
        @else
            {{-- ✅ Jika kontak sudah ada --}}
            <div class="bg-gray-800 p-6 rounded-lg shadow-md space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4 justify-items-center">
                    {{-- WhatsApp --}}
                    @if(!empty($contact->whatsapp))
                        <a href="{{ $contact->whatsapp }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-whatsapp text-green-500 text-4xl"></i>
                        </a>
                    @endif

                    {{-- Instagram --}}
                    @if(!empty($contact->instagram))
                        <a href="{{ $contact->instagram }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-instagram text-pink-500 text-4xl"></i>
                        </a>
                    @endif

                    {{-- Twitter --}}
                    @if(!empty($contact->twitter))
                        <a href="{{ $contact->twitter }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-twitter text-sky-500 text-4xl"></i>
                        </a>
                    @endif

                    {{-- TikTok --}}
                    @if(!empty($contact->tiktok))
                        <a href="{{ $contact->tiktok }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-tiktok text-white text-4xl"></i>
                        </a>
                    @endif

                    {{-- LinkedIn --}}
                    @if(!empty($contact->linkedin))
                        <a href="{{ $contact->linkedin }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-linkedin text-blue-600 text-4xl"></i>
                        </a>
                    @endif

                    {{-- GitHub --}}
                    @if(!empty($contact->github))
                        <a href="{{ $contact->github }}" target="_blank" class="hover:scale-110 transition">
                            <i class="fab fa-github text-gray-300 text-4xl"></i>
                        </a>
                    @endif
                </div>

                <div class="text-center">
                    <button 
                        @click="openForm = true" 
                        class="mt-6 bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded text-white font-semibold transition">
                        Edit Kontak
                    </button>
                </div>
            </div>

        @endif


        {{-- 🟣 Modal Form Tambah/Edit Kontak --}}
        <div 
            x-show="openForm" 
            class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50"
            x-transition
        >
            <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-2xl relative">
                <h3 class="text-2xl font-bold mb-6 text-center">Form Kontak</h3>

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="whatsapp" placeholder="WhatsApp" value="{{ old('whatsapp', $contact->whatsapp ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="text" name="instagram" placeholder="Instagram" value="{{ old('instagram', $contact->instagram ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="text" name="twitter" placeholder="Twitter" value="{{ old('twitter', $contact->twitter ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="text" name="tiktok" placeholder="TikTok" value="{{ old('tiktok', $contact->tiktok ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="text" name="linkedin" placeholder="LinkedIn" value="{{ old('linkedin', $contact->linkedin ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <input type="text" name="github" placeholder="GitHub" value="{{ old('github', $contact->github ?? '') }}" class="p-3 rounded-lg bg-gray-700 border border-gray-600 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="flex justify-end space-x-3 pt-6">
                        <button type="button" 
                            @click="openForm = false" 
                            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layout>
