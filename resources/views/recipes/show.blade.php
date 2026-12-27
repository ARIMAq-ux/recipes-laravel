<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $recipe->title }}</h3>
                        <p class="text-sm text-gray-500">
                            {{ __('Категория') }}: {{ $recipe->dishCategory ? $recipe->dishCategory->name : __('Без категории') }} ·
                            {{ __('Калорийность') }}: {{ number_format($recipe->total_calories, 0) }} ккал
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        @can('update', $recipe)
                            <a href="{{ route('recipes.edit', $recipe) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Редактировать') }}
                            </a>
                        @endcan

                        <form method="POST" action="{{ route('recipes.favorites.toggle', $recipe) }}" class="inline-block">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                @if (auth()->user()->favorites->contains('recipe_id', $recipe->id))
                                    {{ __('Убрать из избранного') }}
                                @else
                                    {{ __('В избранное') }}
                                @endif
                            </button>
                        </form>

                        @can('delete', $recipe)
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('{{ __('Удалить рецепт?') }}')">
                                    {{ __('Удалить') }}
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                <div class="px-6 py-4">
                    @if ($recipe->image)
                        <div class="w-full h-64 object-cover mb-6">
                            <img src="{{ asset('storage/' . $recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">{{ __('Описание') }}</h4>
                        <p class="text-gray-600 leading-relaxed">{{ $recipe->description }}</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">{{ __('Инструкция приготовления') }}</h4>
                        <p class="text-gray-600 leading-relaxed">{{ $recipe->instructions }}</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">{{ __('Ингредиенты') }}</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Название') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Категория') }}</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Калории / 100г') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($recipe->ingredients as $ingredient)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $ingredient->name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $ingredient->category ?? '-' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">{{ $ingredient->calories_per_100g }} ккал</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('Ингредиенты не добавлены') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">{{ __('Общая калорийность') }}</h4>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($recipe->total_calories, 0) }} ккал</p>
                    </div>

                    <div class="mt-8 border-t border-gray-200 pt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Отзывы') }}</h4>

                        <div class="space-y-4">
                            @forelse ($recipe->reviews as $review)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-sm font-medium text-gray-900">{{ $review->user ? $review->user->name : __('Аноним') }}</span>
                                        <span class="text-sm text-yellow-500">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $review->text }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">{{ __('Отзывов пока нет') }}</p>
                            @endforelse
                        </div>

                        @auth
                            <div class="mt-6 border-t border-gray-200 pt-6">
                                <h5 class="text-sm font-medium text-gray-900 mb-3">{{ __('Оставьте отзыв') }}</h5>
                                <form method="POST" action="{{ route('recipes.reviews.store', $recipe) }}">
                                    @csrf

                                    <div>
                                        <x-input-label for="review_text" :value="__('Текст отзыва')" />
                                        <textarea id="review_text" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="text" rows="3" required>{{ old('text') }}</textarea>
                                        <x-input-error :messages="$errors->get('text')" class="mt-2" />
                                    </div>

                                    <div class="mt-4">
                                        <x-input-label for="review_rating" :value="__('Оценка')" />
                                        <select id="review_rating" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} {{ __('звёзд') }}</option>
                                            @endfor
                                        </select>
                                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                                    </div>

                                    <div class="mt-4">
                                        <x-primary-button>{{ __('Отправить отзыв') }}</x-primary-button>
                                    </div>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
