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
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'type' => 'photos',
            'description' => fake()->sentence(),
            'is_active' => true,
            'show_in_nav' => true,
            'show_on_homepage' => false,
            'is_featured' => false,
            'sort_order' => 1,
        ];
    }
}
