<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div 
      x-data="{
        posts: {{ $postsJson }},
        authors: {{ $authorsJson }},
        categories: {{ $categoriesJson }},
        selectedAuthor: null,
        selectedCategory: null,
        currentPage: 1,
        perPage: 12,
        searchQuery: '',
        get filteredPosts() {
          return this.posts.filter(post => {
            const byAuthor = !this.selectedAuthor || post.user_id === this.selectedAuthor;
            const byCategory = !this.selectedCategory || post.category_id === this.selectedCategory;
            const bySearch = !this.searchQuery || post.judul.toLowerCase().includes(this.searchQuery.toLowerCase());
            return byAuthor && byCategory && bySearch;
          });
        },
        timeAgo(dateString) {
          const date = new Date(dateString);
          const seconds = Math.floor((new Date() - date) / 1000);

          const rtf = new Intl.RelativeTimeFormat('id', { numeric: 'auto' });
          const intervals = [
            { label: 'year', seconds: 31536000 },
            { label: 'month', seconds: 2592000 },
            { label: 'week', seconds: 604800 },
            { label: 'day', seconds: 86400 },
            { label: 'hour', seconds: 3600 },
            { label: 'minute', seconds: 60 },
          ];

          for (const interval of intervals) {
            const count = Math.floor(seconds / interval.seconds);
            if (count >= 1) {
              return rtf.format(-count, interval.label);
            }
          }
          return 'baru saja';
        },
        get paginatedPosts() {
          const start = (this.currentPage - 1) * this.perPage;
          return this.filteredPosts.slice(start, start + this.perPage);
        },
        get totalPages() {
          return Math.ceil(this.filteredPosts.length / this.perPage);
        },
        goToPage(page) {
          if (page >= 1 && page <= this.totalPages) {
            this.currentPage = page;
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }
        },
        get visiblePages() {
          const pages = [];
          const total = this.totalPages;
          const current = this.currentPage;

          if (total <= 6) {
            for (let i = 1; i <= total; i++) pages.push(i);
          } else {
            pages.push(1);
            if (current > 4) pages.push('...');
            const start = Math.max(2, current - 1);
            const end = Math.min(total - 1, current + 1);
            for (let i = start; i <= end; i++) pages.push(i);
            if (current < total - 3) pages.push('...');
            pages.push(total);
          }
          return pages;
        }
      }"
      class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8"
    >
      {{-- Sidebar Filter --}}
      <aside class="lg:col-span-1">
          <div class="relative w-full max-w-md mb-4 ">
            <input
              type="text"
              placeholder="Cari judul postingan..."
              x-model="searchQuery"
              class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
            />
            <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-6 sticky top-24">
          
          {{-- Filter Penulis --}}
          <div class="mb-8">
            <h2 class="text-lg font-bold mb-4 text-gray-900 dark:text-white flex items-center">
              <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              Penulis
            </h2>
            <ul class="space-y-1">
              <li>
                <button 
                  @click="selectedAuthor = null; currentPage = 1"
                  class="block w-full text-left px-3 py-2 rounded-lg text-sm transition-all duration-200"
                  :class="!selectedAuthor 
                    ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' 
                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50'"
                >
                  Semua Penulis
                </button>
              </li>
              <template x-for="author in authors" :key="author.id">
                <li>
                  <button 
                    @click="selectedAuthor = author.id; currentPage = 1"
                    class="block w-full text-left px-3 py-2 rounded-lg text-sm transition-all duration-200"
                    :class="selectedAuthor === author.id 
                      ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' 
                      : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50'"
                    x-text="author.name"
                  ></button>
                </li>
              </template>
            </ul>
          </div>

          {{-- Filter Kategori --}}
          <div>
            <h2 class="text-lg font-bold mb-4 text-gray-900 dark:text-white flex items-center">
              <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
              Kategori
            </h2>
            <select 
              x-model.number="selectedCategory" 
              @change="currentPage = 1"
              class="w-full px-4 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
            >
              <option :value="null">Semua Kategori</option>
              <template x-for="category in categories" :key="category.id">
                <option :value="category.id" x-text="category.name"></option>
              </template>
            </select>
          </div>
        </div>
      </aside>

{{-- Daftar Post --}}
<div class="lg:col-span-3" x-data>
  <template x-if="paginatedPosts.length > 0">
    <div>
      <div class="grid gap-6 md:grid-cols-2">
        <template x-for="post in paginatedPosts" :key="post.id">
          <article
            class="group bg-white dark:bg-gray-800 rounded-2xl shadow-md hover:shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-300 hover:-translate-y-1"
          >
            <div class="p-6">
<img 
  :src="post.imageUrl" 
  alt="" 
  class="w-full h-48 object-cover rounded-t-2xl"
onerror="this.src='https://placehold.co/600x300/1e293b/ffffff?text=No+Image';"

/>
              {{-- Header --}}
              <div class="flex justify-between items-center mb-4">
                  <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-white"
                    :style="`background-color: ${post.category?.color || '#234234'}`"
                    x-text="post.category?.name || 'Umum'"
                  ></span>

                <time
                  class="text-xs text-gray-500 dark:text-gray-400 flex items-center"
                  x-text="timeAgo(post.created_at)"
                ></time>

              </div>

              {{-- Title --}}
              <h2
                class="mb-3 text-xl font-bold tracking-tight text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200 line-clamp-2"
              >
                <a :href="`/posts/${post.slug}`" x-text="post.judul"></a>
              </h2>

              {{-- Excerpt --}}
              <p
                class="mb-5 text-sm text-gray-600 dark:text-gray-400 line-clamp-3"
                x-text="post.content.length > 130 ? post.content.substring(0,130) + '...' : post.content"
              ></p>

              {{-- Footer --}}
              <div
                class="flex justify-between items-center pt-4 border-t border-gray-100 dark:border-gray-700"
              >
                <div class="flex items-center space-x-3">
                  <div
                    class="w-9 h-9 bg-linear-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md"
                    x-text="post.user.name.charAt(0).toUpperCase()"
                  ></div>
                  <span
                    class="text-sm font-medium text-gray-700 dark:text-gray-300"
                    x-text="post.user.name"
                  ></span>
                </div>

                <a
                  :href="`/posts/${post.slug}`"
                  class="inline-flex items-center text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors duration-200"
                >
                  Baca
                  <svg
                    class="ml-1 w-4 h-4 group-hover:translate-x-1 transition-transform duration-200"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </a>
              </div>
            </div>
          </article>
        </template>
      </div>

      {{-- Pagination --}}
      <div class="mt-10 flex justify-center space-x-2">
        <button
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="px-3 py-1 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-gray-700"
        >
          Prev
        </button>

        <template x-for="page in visiblePages" :key="page">
          <button
            @click="typeof page === 'number' && goToPage(page)"
            class="px-3 py-1 text-sm rounded-md border border-gray-300 dark:border-gray-600"
            :class="{
              'bg-blue-600 text-white border-blue-600': page === currentPage,
              'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700': page !== currentPage
            }"
            x-text="page"
          ></button>
        </template>

        <button
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="px-3 py-1 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 disabled:opacity-50 hover:bg-gray-100 dark:hover:bg-gray-700"
        >
          Next
        </button>
      </div>
    </div>
  </template>

  {{-- Empty State --}}
  <template x-if="filteredPosts.length === 0">
    <div class="text-center py-16">
      <svg
        class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-600"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        ></path>
      </svg>
      <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">
        Tidak ada postingan yang cocok dengan filter
      </p>
      <button
        @click="selectedAuthor = null; selectedCategory = null; searchQuery = ''; currentPage = 1"
        class="mt-4 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors duration-200"
      >
        Reset Filter
      </button>
    </div>
  </template>
</div>

      </div>
    </div>
  </div>
</x-layout>