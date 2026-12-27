<?php

use App\Http\Controllers\DishCategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('dish-categories', DishCategoryController::class);
    Route::resource('ingredients', IngredientController::class);

    Route::post('recipes/{recipe}/reviews', [ReviewController::class, 'store'])->name('recipes.reviews.store');
    Route::delete('recipes/{recipe}/reviews/{review}', [ReviewController::class, 'destroy'])->name('recipes.reviews.destroy');
    Route::post('recipes/{recipe}/favorites', [FavoriteController::class, 'toggle'])->name('recipes.favorites.toggle');
    Route::get('favorites', [FavoriteController::class, 'index'])->name('favorites.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Публичные маршруты рецептов (каталог доступен без входа).
// search регистрируем ДО Route::resource, иначе GET /recipes/search
// попадёт в show с параметром {recipe} = 'search'.
Route::get('recipes/search', [RecipeController::class, 'search'])->name('recipes.search');
Route::resource('recipes', RecipeController::class);

require __DIR__.'/auth.php';
