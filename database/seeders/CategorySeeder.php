<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Elektronika',
            'Transport',
            'Uy va Bog',
            'Kiyim-kechak',
            'Bolalar uchun',
            'Ish va Xizmatlar',
            'Ko`chmas mulk',
            'Sport va Hordiq',
            'Kitoblar',
            'Telefonlar',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'image' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
