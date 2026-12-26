<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Овощи', 'Мясо', 'Рыба', 'Молочные продукты', 'Зерновые', 'Фрукты', 'Орехи', 'Специи'];

        return [
            'name' => fake()->unique()->word(),
            'category' => fake()->randomElement($categories),
            'calories_per_100g' => fake()->randomFloat(2, 0, 900),
        ];
    }
}
