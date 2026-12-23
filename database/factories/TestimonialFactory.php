<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'client_name' => fake()->name(),
            'review' => fake()->paragraph(),
            'event_type' => 'Wedding',
            'rating' => 5,
            'is_sample' => true,
            'is_approved' => false,
            'is_featured' => false,
            'sort_order' => 1,
        ];
    }
}
