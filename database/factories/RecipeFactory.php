<?php

namespace Database\Factories;

use App\Models\DishCategory;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'dish_category_id' => DishCategory::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'instructions' => fake()->paragraphs(3, true),
            'image' => 'https://picsum.photos/400/300',
            'total_calories' => fake()->randomFloat(2, 100, 1500),
        ];
    }
}
