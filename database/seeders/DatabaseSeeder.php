<?php

namespace Database\Seeders;

use App\Models\DishCategory;
use App\Models\Favorite;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        $users = User::factory(5)->create();

        // Create dish categories
        $categories = DishCategory::factory(6)->create();

        // Create ingredients
        Ingredient::factory(20)->create();

        // Create recipes
        $recipes = Recipe::factory(15)
            ->for($users->random())
            ->for($categories->random())
            ->create();

        // Add ingredients to recipes via pivot
        $recipes->each(function ($recipe) {
            $recipe->ingredients()->attach(
                Ingredient::inRandomOrder()->limit(fake()->numberBetween(1, 5))->pluck('id'),
                ['quantity' => fake()->randomFloat(2, 10, 500)]
            );
        });

        // Create reviews
        Review::factory(30)->create();

        // Create favorites
        Favorite::factory(20)->create();

        // Create a default test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
