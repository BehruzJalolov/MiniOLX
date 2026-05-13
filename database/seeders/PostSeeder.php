<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id')->all();
        $userIds = User::query()->pluck('id')->all();

        Post::factory()
            ->count(40)
            ->state(fn () => [
                'category_id' => fake()->randomElement($categoryIds),
                'user_id' => fake()->randomElement($userIds),
            ])
            ->create();
    }
}
