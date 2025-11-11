<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::truncate();

        $posts = [
            [
                'user_id' => 1,
                'category_id' => 1,
                'judul' => 'Inovasi AI dalam Dunia Teknologi',
                'slug' => 'inovasi-ai-dalam-dunia-teknologi',
                'author' => 'Kimid Dayo',
                'tanggal' => now(),
                'content' => 'Kecerdasan buatan (AI) kini menjadi motor utama perkembangan teknologi modern...'
            ],
            [
                'user_id' => 2,
                'category_id' => 2,
                'judul' => 'Peran Media Digital dalam Pendidikan Abad 21',
                'slug' => 'peran-media-digital-dalam-pendidikan-abad-21',
                'author' => 'Ayu Lestari',
                'tanggal' => now(),
                'content' => 'Digitalisasi pendidikan memudahkan akses belajar namun juga menuntut kemampuan literasi digital...'
            ],
            [
                'user_id' => 3,
                'category_id' => 3,
                'judul' => 'Gaya Hidup Sehat di Era Modern',
                'slug' => 'gaya-hidup-sehat-di-era-modern',
                'author' => 'Rizal Maulana',
                'tanggal' => now(),
                'content' => 'Kesadaran masyarakat terhadap pentingnya gaya hidup sehat meningkat pesat di era modern ini...'
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
