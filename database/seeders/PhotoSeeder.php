<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::query()->select('id')->each(function (Post $post): void {
            $count = fake()->numberBetween(1, 4);
            $primaryIndex = fake()->numberBetween(1, $count);

            for ($i = 1; $i <= $count; $i++) {
                Photo::factory()->create([
                    'post_id' => $post->id,
                    'is_primary' => $i === $primaryIndex,
                    'sort_order' => $i - 1,
                ]);
            }
        });
    }
}
