<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 3 user penulis
        User::factory()->createMany([
            ['name' => 'Kimid Dayo', 'email' => 'kimid@example.com'],
            ['name' => 'Alya Putri', 'email' => 'alya@example.com'],
            ['name' => 'Rizal Nanda', 'email' => 'rizal@example.com'],
        ]);

        // Buat beberapa kategori dengan warna berbeda
        $categories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'color' => '#1e40af'], // biru tua
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'color' => '#047857'], // hijau tua
            ['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup', 'color' => '#9333ea'], // ungu
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'color' => '#dc2626'], // merah
            ['name' => 'Seni & Budaya', 'slug' => 'seni-budaya', 'color' => '#f59e0b'], // kuning
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }


        // Buat 50 postingan acak dengan relasi kategori & user
        Post::factory(100)->create();

        // Tambahkan beberapa post manual biar kelihatan lebih menarik
        Post::create([
            'category_id' => 1,
            'user_id' => 1,
            'judul' => 'Inovasi AI dalam Dunia Teknologi',
            'slug' => 'inovasi-ai-dalam-dunia-teknologi',
            'tanggal' => now()->subDays(5),
            'content' => 'Kecerdasan buatan (AI) kini menjadi motor utama perkembangan teknologi modern. Dari otomatisasi industri hingga layanan personalisasi, AI mengubah cara kita bekerja dan berinteraksi dengan teknologi.',
        ]);

        Post::create([
            'category_id' => 2,
            'user_id' => 2,
            'judul' => 'Pentingnya Literasi Digital bagi Pelajar',
            'slug' => 'pentingnya-literasi-digital-bagi-pelajar',
            'tanggal' => now()->subDays(10),
            'content' => 'Di era serba digital, literasi digital bukan lagi sekadar kemampuan menggunakan perangkat teknologi, tetapi juga kemampuan memahami, mengevaluasi, dan menciptakan konten digital secara kritis.',
        ]);

        Post::create([
            'category_id' => 3,
            'user_id' => 3,
            'judul' => 'Gaya Hidup Sehat di Tengah Kesibukan Modern',
            'slug' => 'gaya-hidup-sehat-di-tengah-kesibukan-modern',
            'tanggal' => now()->subDays(3),
            'content' => 'Menjaga keseimbangan antara pekerjaan dan kesehatan menjadi tantangan besar. Namun, dengan pola hidup sehat yang teratur, kita dapat mencapai produktivitas maksimal tanpa mengorbankan kesehatan.',
        ]);
    }
}
