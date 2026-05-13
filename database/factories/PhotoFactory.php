<?php

namespace Database\Factories;

use App\Models\Photo;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    protected $model = Photo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'path' => 'posts/' . fake()->uuid() . '.jpg',
            'is_primary' => false,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
