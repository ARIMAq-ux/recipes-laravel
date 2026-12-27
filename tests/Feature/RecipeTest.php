<?php

namespace Tests\Feature;

use App\Models\DishCategory;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_recipe(): void
    {
        $response = $this->post('/recipes', [
            'title' => 'Test Recipe',
            'description' => 'Test description',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_recipe(): void
    {
        $user = User::factory()->create();
        $category = DishCategory::factory()->create();
        $ingredients = Ingredient::factory()->count(2)->create();

        $response = $this->actingAs($user)->post('/recipes', [
            'title' => 'Тестовый рецепт',
            'dish_category_id' => $category->id,
            'description' => 'Описание рецепта',
            'instructions' => 'Инструкция приготовления',
            'total_calories' => 500,
            'ingredients' => $ingredients->pluck('id')->toArray(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('recipes', [
            'title' => 'Тестовый рецепт',
            'user_id' => $user->id,
        ]);

        $recipe = Recipe::where('title', 'Тестовый рецепт')->first();
        $this->assertNotNull($recipe);
        $this->assertCount(2, $recipe->ingredients);
    }

    public function test_recipe_title_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/recipes', [
            'title' => '',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_user_can_view_recipe_list(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $user->id, 'title' => 'Тестовый рецепт']);

        $response = $this->actingAs($user)->get('/recipes');

        $response->assertOk();
        $response->assertSee('Тестовый рецепт');
    }

    public function test_user_can_view_single_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/recipes/'.$recipe->id);

        $response->assertOk();
        $response->assertSee($recipe->title);
    }

    public function test_user_can_edit_own_recipe(): void
    {
        $user = User::factory()->create();
        $category = DishCategory::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $user->id, 'title' => 'Старый заголовок', 'dish_category_id' => $category->id]);

        $response = $this->actingAs($user)->put('/recipes/'.$recipe->id, [
            'title' => 'Новый заголовок',
            'dish_category_id' => $category->id,
            'description' => 'Новое описание',
            'total_calories' => 300,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('recipes', [
            'id' => $recipe->id,
            'title' => 'Новый заголовок',
        ]);
    }

    public function test_user_cannot_edit_another_users_recipe(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->put('/recipes/'.$recipe->id, [
            'title' => 'Хакнутый заголовок',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('recipes', [
            'id' => $recipe->id,
            'title' => 'Хакнутый заголовок',
        ]);
    }

    public function test_user_can_delete_own_recipe(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete('/recipes/'.$recipe->id);

        $response->assertRedirect();
        $this->assertDatabaseMissing('recipes', ['id' => $recipe->id]);
    }

    public function test_user_cannot_delete_another_users_recipe(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->delete('/recipes/'.$recipe->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('recipes', ['id' => $recipe->id]);
    }

    public function test_search_by_ingredients_filters_recipes(): void
    {
        $user = User::factory()->create();
        $ingredient1 = Ingredient::factory()->create(['name' => 'Помидор']);
        $ingredient2 = Ingredient::factory()->create(['name' => 'Огурец']);

        $recipeWithBoth = Recipe::factory()->create(['user_id' => $user->id, 'title' => 'Рецепт с обоими']);
        $recipeWithBoth->ingredients()->attach($ingredient1->id);
        $recipeWithBoth->ingredients()->attach($ingredient2->id);

        $recipeWithOne = Recipe::factory()->create(['user_id' => $user->id, 'title' => 'Рецепт с одним']);
        $recipeWithOne->ingredients()->attach($ingredient1->id);

        $response = $this->actingAs($user)->get('/recipes?ingredients[]='.$ingredient1->id.'&ingredients[]='.$ingredient2->id);

        $response->assertOk();
        $response->assertSee('Рецепт с обоими');
        $response->assertDontSee('Рецепт с одним');
    }
}
