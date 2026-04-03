<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $tutorialCategory = Category::query()->where('slug', 'tutorials')->first();

        if ($tutorialCategory === null) {
            return;
        }

        Post::query()->firstOrCreate(
            ['title' => 'Welcome to the blog'],
            [
                'category_id' => $tutorialCategory->id,
                'post_text' => 'This is a sample post seeded for your new Laravel blog.',
            ],
        );
    }
}
