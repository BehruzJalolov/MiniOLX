<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);
        $status = fake()->randomElement(['draft', 'active', 'sold', 'archived']);
        $publishedAt = $status === 'draft' ? null : fake()->dateTimeBetween('-2 months', 'now');

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 99999),
            'description' => fake()->paragraphs(2, true),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'price' => fake()->randomFloat(2, 10000, 50000000),
            'currency' => 'UZS',
            'location' => fake()->randomElement([
                'Toshkent',
                'Samarqand',
                'Andijon',
                'Fargona',
                'Namangan',
                'Buxoro',
                'Xorazm',
                'Sirdaryo',
            ]),
            'condition' => fake()->randomElement(['new', 'used']),
            'status' => $status,
            'stars' => fake()->numberBetween(0, 5),
            'views' => fake()->numberBetween(0, 5000),
            'phone' => '+998' . fake()->numerify('#########'),
            'published_at' => $publishedAt,
            'expires_at' => $publishedAt ? fake()->dateTimeBetween($publishedAt, '+30 days') : null,
        ];
    }
}
