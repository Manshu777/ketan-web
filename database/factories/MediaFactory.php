<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'type' => 'image',
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'alt_text' => $title,
            'disk' => 'public',
            'original_disk' => 'local',
            'status' => 'ready',
            'is_featured' => true,
            'is_active' => true,
            'is_sample' => true,
            'width' => 800,
            'height' => 1000,
            'sort_order' => 1,
        ];
    }
}
