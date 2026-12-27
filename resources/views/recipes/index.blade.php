<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Рецепты') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center sm:flex-row flex-col gap-4">
                    <div class="flex items-center space-x-2">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Все рецепты') }}</h3>
                    </div>
                    <div>
                        <a href="{{ route('recipes.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Добавить рецепт') }}
                        </a>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <form method="GET" action="{{ route('recipes.index') }}" class="flex flex-col sm:flex-row gap-4 mb-6">
                        <div class="flex-1 min-w-0">
                            <x-input-label for="search" :value="__('Поиск по названию или ингредиентам')" />
                            <x-text-input id="search" class="block mt-1 w-full" type="text" name="q" value="{{ request('q') }}" />
                        </div>

                        <div class="flex-1 min-w-0">
                            <x-input-label for="sort" :value="__('Сортировка')" />
                            <select id="sort" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="sort">
                                <option value="date" {{ request('sort', 'date') === 'date' ? 'selected' : '' }}>{{ __('По дате') }}</option>
                                <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>{{ __('По рейтингу') }}</option>
                                <option value="calories" {{ request('sort') === 'calories' ? 'selected' : '' }}>{{ __('По калорийности') }}</option>
                            </select>
                        </div>

                        <x-primary-button>
                            {{ __('Найти') }}
                        </x-primary-button>

                        <a href="{{ route('recipes.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Сбросить') }}
                        </a>
                    </form>
                </div>

                @if ($ingredients->count() > 0)
                    <div class="px-6 py-4 border-b border-gray-200">
                        <form method="GET" action="{{ route('recipes.index') }}" class="flex flex-wrap gap-2 items-center">
                            <input type="hidden" name="q" value="{{ request('q') }}">
                            <input type="hidden" name="sort" value="{{ request('sort', 'date') }}">
                            <span class="text-sm font-medium text-gray-500 mr-2">{{ __('Ингредиенты:') }}</span>

                            @foreach ($ingredients as $ingredient)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" {{ in_array($ingredient->id, $ingredientIds ?? []) ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">{{ $ingredient->name }}</span>
                                </label>
                            @endforeach
                        </form>
                    </div>
                @endif

                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($recipesPaginated->items() as $recipe)
                            <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200">
                                @if ($recipe->image)
                                    <img src="{{ asset('storage/' . $recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                        <span class="text-gray-400 text-sm">{{ __('Без изображения') }}</span>
                                    </div>
                                @endif
                                <div class="px-6 py-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h5 class="text-gray-900 text-lg font-medium">{{ $recipe->title }}</h5>
                                            <p class="mt-1 text-sm text-gray-500">{{ $recipe->dishCategory ? $recipe->dishCategory->name : __('Без категории') }}</p>
                                        </div>
                                        <span class="text-indigo-600 text-sm font-medium">{{ number_format($recipe->totalCaloriesFromIngredients(), 0) }} ккал</span>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $recipe->description }}</p>
                                    <div class="mt-4 flex justify-between">
                                        <a href="{{ route('recipes.show', $recipe) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">{{ __('Подробнее') }}</a>
                                        <form method="POST" action="{{ route('recipes.favorites.toggle', $recipe) }}" class="inline-block">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                @auth
                                                    @if (auth()->user()->favorites->contains('recipe_id', $recipe->id))
                                                        {{ __('Убрать из избранного') }}
                                                    @else
                                                        {{ __('В избранное') }}
                                                    @endif
                                                @else
                                                    {{ __('В избранное') }}
                                                @endauth
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full px-6 py-4 text-center text-sm text-gray-500">{{ __('Рецепты не найдены') }}</div>
                        @endforelse
                    </div>

                    {{ $recipesPaginated->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
