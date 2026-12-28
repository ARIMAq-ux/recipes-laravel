<?php

namespace App\Http\Controllers;

use App\Models\DishCategory;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show', 'search']);
    }

    public function index(Request $request)
    {
        $search = $request->query('q');
        $sort = $request->query('sort', 'latest');
        $direction = $request->query('direction', 'desc');

        $recipes = Recipe::query()
            ->with(['dishCategory', 'user', 'ingredients', 'reviews'])
            ->when($search, function ($q) use ($search) {
                $q->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('ingredients', function ($inner) use ($search) {
                            $inner->where('ingredients.name', 'like', "%{$search}%");
                        });
                });
            });

        if ($sort === 'rating') {
            $recipes->withAvg('reviews', 'rating')->orderBy('reviews_avg_rating', $direction);
        } elseif ($sort === 'calories') {
            $recipes->orderBy('total_calories', $direction);
        } else {
            if ($direction === 'asc') {
                $recipes->oldest();
            } else {
                $recipes->latest();
            }
        }

        $recipesPaginated = $recipes->paginate(12)->withQueryString();

        return view('recipes.index', compact('recipesPaginated', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $categories = DishCategory::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('recipes.create', compact('categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'dish_category_id' => 'nullable|exists:dish_categories,id',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'total_calories' => 'nullable|numeric|min:0',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'dish_category_id' => $validated['dish_category_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'total_calories' => $validated['total_calories'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('recipes', 'public');
            $data['image'] = $path;
        }

        $recipe = Recipe::create($data);

        if (! empty($validated['ingredients'])) {
            $recipe->ingredients()->sync($validated['ingredients']);
        }

        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт создан');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['dishCategory', 'user', 'ingredients', 'reviews.user']);

        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $categories = DishCategory::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('recipes.edit', compact('recipe', 'categories', 'ingredients'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'dish_category_id' => 'nullable|exists:dish_categories,id',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'total_calories' => 'nullable|numeric|min:0',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id',
        ]);

        $data = [
            'dish_category_id' => $validated['dish_category_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'total_calories' => $validated['total_calories'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            if ($recipe->image) {
                Storage::disk('public')->delete($recipe->image);
            }
            $path = $request->file('image')->store('recipes', 'public');
            $data['image'] = $path;
        }

        $recipe->update($data);

        if (isset($validated['ingredients'])) {
            $recipe->ingredients()->sync($validated['ingredients']);
        }

        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт обновлён');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorize('delete', $recipe);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Рецепт удалён');
    }

    public function search(Request $request)
    {
        $query = $request->query('q');

        $sort = $request->query('sort', 'date');
        $direction = $request->query('direction', 'desc');

        $recipes = Recipe::query()
            ->with(['dishCategory', 'user'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhereHas('ingredients', function ($ing) use ($query) {
                            $ing->where('ingredients.name', 'like', "%{$query}%");
                        });
                });
            });

        if ($sort === 'rating') {
            $recipes->withAvg('reviews', 'rating')->orderBy('reviews_avg_rating', $direction);
        } elseif ($sort === 'calories') {
            $recipes->orderBy('total_calories', $direction);
        } else {
            if ($direction === 'asc') {
                $recipes->oldest();
            } else {
                $recipes->latest();
            }
        }

        $recipes = $recipes->paginate(12)->withQueryString();

        return view('recipes.search', compact('recipes', 'query', 'sort', 'direction'));
    }
}
