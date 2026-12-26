<?php

namespace App\Http\Controllers;

use App\Models\DishCategory;
use Illuminate\Http\Request;

class DishCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index()
    {
        $categories = DishCategory::withCount('recipes')->latest()->paginate(12);

        return view('dish-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('dish-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:dish_categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        DishCategory::create($validated);

        return redirect()->route('dish-categories.index')->with('success', 'Категория создана');
    }

    public function show(DishCategory $dishCategory)
    {
        return view('dish-categories.show', compact('dishCategory'));
    }

    public function edit(DishCategory $dishCategory)
    {
        return view('dish-categories.edit', compact('dishCategory'));
    }

    public function update(Request $request, DishCategory $dishCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:dish_categories,name,'.$dishCategory->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $dishCategory->update($validated);

        return redirect()->route('dish-categories.index')->with('success', 'Категория обновлена');
    }

    public function destroy(DishCategory $dishCategory)
    {
        $dishCategory->delete();

        return redirect()->route('dish-categories.index')->with('success', 'Категория удалена');
    }
}
