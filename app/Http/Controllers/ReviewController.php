<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $review = Review::updateOrCreate(
            ['recipe_id' => $recipe->id, 'user_id' => auth()->id()],
            $validated
        );

        return back()->with('review_saved', $review->wasRecentlyCreated ? 'Отзыв добавлен' : 'Отзыв обновлён');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);

        $review->delete();

        return back()->with('review_deleted', 'Отзыв удалён');
    }
}
