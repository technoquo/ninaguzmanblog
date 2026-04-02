<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\PhotoCommission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhotoCommission>
 */
class PhotoCommissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commission_id' => Gallery::factory(),
            'image' => 'photos/gallery/placeholder.jpg',
            'caption' => fake()->optional()->sentence(),
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}
