<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $ingredient->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $ingredient->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ __('Категория') }}: {{ $ingredient->category ?? __('Не указана') }} ·
                            {{ __('Калории / 100г') }}: {{ $ingredient->calories_per_100g }} ккал
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        @auth
                            <a href="{{ route('ingredients.edit', $ingredient) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Редактировать') }}
                            </a>
                        @endauth

                        <form method="POST" action="{{ route('ingredients.destroy', $ingredient) }}" class="inline-block" @can('delete', $ingredient) @else style="display:none" @endcan>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('{{ __('Удалить ингредиент?') }}')">
                                {{ __('Удалить') }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Рецепты с этим ингредиентом') }}</h4>
                    <p class="text-sm text-gray-500 mb-4">{{ $ingredient->recipes->count() }} {{ __('рецепт(ов)') }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($ingredient->recipes as $recipe)
                            <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200">
                                @if ($recipe->image)
                                    <img src="{{ asset('storage/' . $recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                        <span class="text-gray-400 text-sm">{{ __('Без изображения') }}</span>
                                    </div>
                                @endif
                                <div class="px-6 py-4">
                                    <h5 class="text-gray-900 text-lg font-medium">{{ $recipe->title }}</h5>
                                    <p class="mt-1 text-sm text-gray-500">{{ $recipe->dishCategory ? $recipe->dishCategory->name : __('Без категории') }}</p>
                                    <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $recipe->description }}</p>
                                    <div class="mt-4 flex justify-between">
                                        <a href="{{ route('recipes.show', $recipe) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">{{ __('Подробнее') }}</a>
                                        <span class="text-indigo-600 text-sm font-medium">{{ number_format($recipe->totalCaloriesFromIngredients(), 0) }} ккал</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full px-6 py-4 text-center text-sm text-gray-500">{{ __('Рецепты с этим ингредиентом не найдены') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>