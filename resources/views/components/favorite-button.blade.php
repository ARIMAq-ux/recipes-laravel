@props(['recipe', 'isFavorited' => false])

<form method="POST" action="{{ route('recipes.favorites.toggle', $recipe) }}" class="inline-flex items-center gap-2">
    @csrf

    <button type="submit" class="px-3 py-1.5 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 flex items-center gap-1">
        <span>❤️</span>
        @if ($isFavorited)
            {{ __('Убрать из избранного') }}
        @else
            {{ __('В избранное') }}
        @endif
    </button>
</form>
