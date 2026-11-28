<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mimeType = fake()->randomElement(array_keys($mimeTypes));
        $extension = $mimeTypes[$mimeType];
        $filename = fake()->uuid().'.'.$extension;

        return [
            'user_id' => User::factory(),
            'disk' => 'public',
            'path' => "galleries/{$filename}",
            'original_name' => fake()->words(2, true).'.'.$extension,
            'title' => fake()->optional(0.7)->sentence(3),
            'mime_type' => $mimeType,
            'size' => fake()->numberBetween(50_000, 4_000_000),
        ];
    }
}
