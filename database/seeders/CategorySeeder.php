<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'News', 'slug' => 'news'],
            ['name' => 'Tutorials', 'slug' => 'tutorials'],
            ['name' => 'Announcements', 'slug' => 'announcements'],
        ];

        foreach ($categories as $attributes) {
            Category::query()->firstOrCreate(
                ['slug' => $attributes['slug']],
                ['name' => $attributes['name']],
            );
        }
    }
}
