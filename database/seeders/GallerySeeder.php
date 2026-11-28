<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        User::query()->each(function (User $user) use ($mimeTypes): void {
            foreach (range(1, fake()->numberBetween(2, 8)) as $_) {
                $mimeType = fake()->randomElement(array_keys($mimeTypes));
                $extension = $mimeTypes[$mimeType];
                $filename = fake()->uuid().'.'.$extension;

                Gallery::query()->create([
                    'user_id' => $user->id,
                    'disk' => 'public',
                    'path' => "gallery/{$user->id}/{$filename}",
                    'original_name' => fake()->words(2, true).'.'.$extension,
                    'title' => fake()->optional(0.7)->sentence(3),
                    'mime_type' => $mimeType,
                    'size' => fake()->numberBetween(50_000, 4_000_000),
                ]);
            }
        });
    }
}
