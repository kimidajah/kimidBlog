<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $judul = $this->faker->sentence(5);
        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'judul' => $judul,
            'slug' => Str::slug($judul) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'tanggal' => $this->faker->dateTimeBetween('-1 years', 'now'),
            'content' => $this->faker->paragraphs(5, true),
        ];
    }
}
