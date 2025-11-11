<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        // Ambil semua post milik user login
        $posts = Post::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Ambil kategori unik dari post user
        $categories = $posts->pluck('category.name')->unique()->filter();

        $categoryImages = [];

        foreach ($categories as $categoryName) {
            $cacheKey = "unsplash_{$categoryName}";

            // Simpan hasil ke cache selama 12 jam agar cepat
            $categoryImages[$categoryName] = Cache::remember($cacheKey, now()->addHours(12), function () use ($categoryName) {
                try {
                    $response = Http::timeout(8)->get('https://api.unsplash.com/photos/random', [
                        'query' => $categoryName,
                        'client_id' => 'rm88AbU78yJDQdKOmFR70jAxjv2fFao8fqcJMbaSEZ8',
                        'orientation' => 'landscape',
                    ]);

                    if ($response->successful() && isset($response['urls']['regular'])) {
                        return $response['urls']['regular'];
                    }
                } catch (\Throwable $e) {
                    // Jika gagal, fallback ke Unsplash featured
                }

                // Fallback ke Unsplash tanpa API key
                return "https://source.unsplash.com/featured/?" . urlencode($categoryName);
            });
        }

        // Tambahkan imageUrl ke setiap post
        $posts->transform(function ($post) use ($categoryImages) {
            $categoryName = $post->category->name ?? 'general';
            $post->imageUrl = $categoryImages[$categoryName] ?? "https://source.unsplash.com/featured/?" . urlencode($categoryName);
            return $post;
        });

        return view('home', [
            'title' => 'Home Page',
            'posts' => $posts,
        ]);
    }
}
