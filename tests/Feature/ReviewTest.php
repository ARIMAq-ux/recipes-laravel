<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_add_review(): void
    {
        $recipe = Recipe::factory()->create();

        $response = $this->post('/recipes/' . $recipe->id . '/reviews', [
            'text' => 'Отзыв',
            'rating' => 5,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_add_review(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/reviews', [
            'text' => 'Отличный рецепт!',
            'rating' => 5,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'recipe_id' => $recipe->id,
            'user_id' => $user->id,
            'text' => 'Отличный рецепт!',
            'rating' => 5,
        ]);
    }

    public function test_review_rating_must_be_between_1_and_5(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/reviews', [
            'text' => 'Отзыв',
            'rating' => 0,
        ]);

        $response->assertSessionHasErrors('rating');

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/reviews', [
            'text' => 'Отзыв',
            'rating' => 6,
        ]);

        $response->assertSessionHasErrors('rating');
    }

    public function test_review_text_is_required(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();

        $response = $this->actingAs($user)->post('/recipes/' . $recipe->id . '/reviews', [
            'rating' => 5,
        ]);

        $response->assertSessionHasErrors('text');
    }

    public function test_user_can_delete_own_review(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $review = \App\Models\Review::factory()->create(['recipe_id' => $recipe->id, 'user_id' => $user->id]);

        $response = $this->actingAs($user)->delete('/recipes/' . $recipe->id . '/reviews/' . $review->id);

        $response->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_user_cannot_delete_another_users_review(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $review = \App\Models\Review::factory()->create(['recipe_id' => $recipe->id, 'user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->delete('/recipes/' . $recipe->id . '/reviews/' . $review->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('reviews', ['id' => $review->id]);
    }
}
