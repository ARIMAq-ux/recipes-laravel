<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактировать рецепт') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('Форма редактирования рецепта') }}</h3>
                </div>

                <div class="px-6 py-4">
                    <form method="POST" action="{{ route('recipes.update', $recipe) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" :value="__('Название')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ old('title', $recipe->title) }}" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="dish_category_id" :value="__('Категория')" />
                            <select id="dish_category_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="dish_category_id">
                                <option value="">{{ __('Без категории') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('dish_category_id', $recipe->dish_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('dish_category_id')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Описание')" />
                            <x-text-input id="description" class="block mt-1 w-full" type="text" name="description" value="{{ old('description', $recipe->description) }}" />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="instructions" :value="__('Инструкция приготовления')" />
                            <textarea id="instructions" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" name="instructions" rows="6">{{ old('instructions', $recipe->instructions) }}</textarea>
                            <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="image" :value="__('Изображение')" />
                            <input id="image" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="image" accept="image/*" />
                            <p class="text-xs text-gray-500 mt-1">{{ __('Текущее изображение:') }}</p>
                            @if ($recipe->image)
                                <img src="{{ asset('storage/' . $recipe->image) }}" alt="{{ $recipe->title }}" class="mt-2 max-w-md rounded" />
                            @else
                                <span class="text-xs text-gray-500">{{ __('Без изображения') }}</span>
                            @endif
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="total_calories" :value="__('Общая калорийность (ккал)')" />
                            <x-text-input id="total_calories" class="block mt-1 w-full" type="number" step="0.01" name="total_calories" value="{{ old('total_calories', $recipe->total_calories) }}" />
                            <x-input-error :messages="$errors->get('total_calories')" class="mt-2" />
                        </div>

                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Ингредиенты') }}</h4>

                            <div class="space-y-3" id="ingredients-container">
                                @forelse ($ingredients as $ingredient)
                                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-md bg-gray-50">
                                        <div class="flex items-center space-x-3">
                                            <input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" id="ingredient_{{ $ingredient->id }}" class="rounded text-indigo-600 focus:ring-indigo-500" {{ $recipe->ingredients->contains('id', $ingredient->id) ? 'checked' : '' }} />
                                            <label for="ingredient_{{ $ingredient->id }}" class="text-sm font-medium text-gray-900">{{ $ingredient->name }}</label>
                                            <span class="text-xs text-gray-500">{{ $ingredient->category ?? '' }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs text-gray-500">{{ __('ккал / 100г') }}:</span>
                                            <span class="text-sm font-medium text-gray-700">{{ $ingredient->calories_per_100g }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">{{ __('Ингредиенты не найдены. Добавьте их сначала.') }}</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('recipes.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-3">
                                {{ __('Отмена') }}
                            </a>

                            <x-primary-button>
                                {{ __('Сохранить рецепт') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
