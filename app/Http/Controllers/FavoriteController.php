<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Recipe;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Recipe $recipe)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->where('recipe_id', $recipe->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $added = false;
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'recipe_id' => $recipe->id,
            ]);
            $added = true;
        }

        return back()->with('favorite_toggled', $added ? 'Добавлено в избранное' : 'Удалено из избранного');
    }

    public function index()
    {
        $recipes = Recipe::whereHas('favorites', function ($query) {
            $query->where('user_id', auth()->id());
        })->with(['dishCategory', 'user'])->latest()->paginate(12);

        return view('favorites.index', compact('recipes'));
    }
}
