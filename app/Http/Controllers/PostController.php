<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    private string $unsplashApiKey = 'rm88AbU78yJDQdKOmFR70jAxjv2fFao8fqcJMbaSEZ8';

    /**
     * Tampilkan semua postingan.
     */
    public function index()
    {
        $posts = Post::with(['user', 'category'])->get();

        // Ambil kategori unik
        $categories = $posts->pluck('category.name')->filter()->unique();

        // Ambil / cache gambar kategori
        $categoryImages = [];
        foreach ($categories as $categoryName) {
            $cacheKey = "unsplash_{$categoryName}";
            $categoryImages[$categoryName] = Cache::remember(
                $cacheKey,
                now()->addHours(12),
                fn() => $this->fetchUnsplashImage($categoryName)
            );
        }

        // Tambahkan gambar kategori ke setiap post
        $posts->transform(function ($post) use ($categoryImages) {
            $categoryName = $post->category->name ?? 'random';
            $post->imageUrl = $categoryImages[$categoryName]
                ?? "https://source.unsplash.com/featured/?" . urlencode($categoryName);
            return $post;
        });

        return view('posts', [
            'title' => 'Daftar Postingan',
            'postsJson' => $posts->toJson(JSON_UNESCAPED_SLASHES),
            'authorsJson' => User::select('id', 'name')->get()->toJson(),
            'categoriesJson' => Category::select('id', 'name')->get()->toJson(),
        ]);
    }

    /**
     * Tampilkan satu posting berdasarkan slug.
     */
    public function show($slug)
    {
        $post = Post::getBySlug($slug);

        if (!$post) {
            abort(404);
        }

        $category = urlencode($post->kategori ?? 'random');
        $imageUrl = $this->fetchUnsplashImage($category);

        return view('post', [
            'title' => $post->judul,
            'post' => $post,
            'imageUrl' => $imageUrl,
        ]);
    }

    /**
     * Tampilkan form pembuatan post.
     */
    public function create()
    {
        return view('posts.create', [
            'title' => 'Buat Postingan',
            'categories' => Category::all(),
        ]);
    }

    /**
     * Simpan post baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->judul);
        $imagePath = $this->handleImageUpload($request);

        Post::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'content' => $request->content,
            'image' => $imagePath,
            'user_id' => Auth::id(),
        ]);

        return redirect('/home')->with('success', 'Postingan berhasil dibuat!');
    }

    /**
     * Ambil gambar dari Unsplash atau Source fallback.
     */
    private function fetchUnsplashImage(string $category): string
    {
        try {
            $response = Http::timeout(8)->get('https://api.unsplash.com/photos/random', [
                'query' => $category,
                'client_id' => $this->unsplashApiKey,
                'orientation' => 'landscape',
            ]);

            if ($response->successful() && isset($response['urls']['regular'])) {
                return $response['urls']['regular'];
            }
        } catch (\Exception $e) {
            // Abaikan error API, gunakan fallback
        }

        return "https://source.unsplash.com/featured/?" . urlencode($category);
    }

    /**
     * Proses upload atau ambil gambar kategori default.
     */
    private function handleImageUpload(Request $request): string
    {
        // Jika user upload manual
        if ($request->hasFile('image')) {
            return $request->file('image')->store('posts', 'public');
        }

        // Jika tidak upload, ambil gambar dari kategori Unsplash
        $category = Category::find($request->category_id);
        $categoryName = $category->name ?? 'general';

        return $this->fetchUnsplashImage($categoryName);
    }
}
