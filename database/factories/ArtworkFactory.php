<?php

namespace Database\Factories;

use App\Models\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artwork>
 */
class ArtworkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->catchPhrase(),
            'category' => $this->faker->randomElement(['Impressionism', 'Surrealism', 'Abstract', 'Realism', 'Cubism']),
            'price' => $this->faker->numberBetween(50, 1000),
            'image_path' => $this->faker->imageUrl(640, 480, 'art', true),
        ];
    }
}
