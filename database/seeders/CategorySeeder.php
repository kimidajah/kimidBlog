<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming',
            'color' => '#1e40af', // biru tua
        ]);

        Category::create([
            'name' => 'Data Science',
            'slug' => 'data-science',
            'color' => '#047857', // hijau tua
        ]);

        Category::create([
            'name' => 'UI/UX Design',
            'slug' => 'ui-ux-design',
            'color' => '#9333ea', // ungu
        ]);
    }
}
