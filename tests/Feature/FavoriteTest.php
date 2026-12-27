<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_add_to_favorites(): void
    {
        $recipe = Recipe::factory()->create();

        $response = $this->post('/recipes/' . $recipe->id . '/favorites');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_add_recipe_to_favorites(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/favorites');

        $response->assertRedirect();
        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
        ]);
    }

    public function test_user_can_remove_recipe_from_favorites(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();
        Favorite::create(['user_id' => $user->id, 'recipe_id' => $recipe->id]);

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/favorites');

        $response->assertRedirect();
        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
        ]);
    }

    public function test_user_can_view_favorites_page(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();
        Favorite::create(['user_id' => $user->id, 'recipe_id' => $recipe->id]);

        $response = $this->actingAs($user)->get('/favorites');

        $response->assertOk();
        $response->assertSee($recipe->title);
    }

    public function test_favorites_page_is_empty_when_no_favorites(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/favorites');

        $response->assertOk();
        $response->assertSee('У вас пока нет избранных рецептов');
    }

    public function test_other_users_favorites_are_not_visible(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $recipe = Recipe::factory()->create();
        Favorite::create(['user_id' => $otherUser->id, 'recipe_id' => $recipe->id]);

        $response = $this->actingAs($user)->get('/favorites');

        $response->assertOk();
        $response->assertDontSee($recipe->title);
    }
}
