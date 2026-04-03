<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $label = fake()->words(fake()->numberBetween(2, 4), true);

        return [
            'name' => Str::title($label),
            'slug' => Str::slug($label).'-'.fake()->unique()->numberBetween(100000, 99999999),
        ];
    }
}
