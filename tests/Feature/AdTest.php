<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Post; // E'lonlar modeli
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdTest extends TestCase
{
    use RefreshDatabase; // Har bir testdan keyin bazani tozalab turadi

    /** @test */
    public function e_lonlar_ro_yxati_chiqyaptimi()
    {
        // 1. Bazada bitta e'lon yaratamiz
        Post::factory()->create(['title' => 'Sotiladigan Spark']);

        // 2. API-ga GET so'rov yuboramiz
        $response = $this->getJson('/api/posts');

        // 3. Tekshiramiz: Status 200mi va ichida 'Spark' so'zi bormi?
        $response->assertStatus(200)
                 ->assertJsonFragment(['title' => 'Sotiladigan Spark']);
    }
}