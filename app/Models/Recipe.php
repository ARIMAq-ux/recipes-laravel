<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dish_category_id',
        'title',
        'description',
        'instructions',
        'image',
        'total_calories',
    ];

    protected $casts = [
        'total_calories' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dishCategory()
    {
        return $this->belongsTo(DishCategory::class, 'dish_category_id');
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredient')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function totalCaloriesFromIngredients(): float
    {
        return $this->ingredients->reduce(function ($carry, $ingredient) {
            $quantity = (float) $ingredient->pivot->quantity ?? 0;
            $caloriesPer100g = (float) $ingredient->calories_per_100g ?? 0;

            return $carry + ($caloriesPer100g * $quantity / 100);
        }, 0.0);
    }

    public function averageRating(): float
    {
        if ($this->reviews->isEmpty()) {
            return 0.0;
        }

        return $this->reviews->avg('rating');
    }

    public function hasAllIngredients(array $ingredientIds): bool
    {
        $recipeIngredientIds = $this->ingredients->pluck('id')->all();

        return collect($ingredientIds)->every(fn ($id) => in_array($id, $recipeIngredientIds));
    }
}
