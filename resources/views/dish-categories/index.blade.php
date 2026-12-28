<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Категории блюд') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center sm:flex-row flex-col">
                    <div class="flex items-center space-x-2">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Все категории') }}</h3>
                    </div>
                    <div>
                        <a href="{{ route('dish-categories.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Добавить категорию') }}
                        </a>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <div class="flex flex-col">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 rounded-lg overflow-hidden shadow-sm border border-gray-100">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">{{ __('Название') }}</th>
                                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">{{ __('Описание') }}</th>
                                        <th scope="col" class="relative px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">{{ __('Рецепты') }}</th>
                                        <th scope="col" class="relative px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase tracking-wider">{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($categories as $category)
                                        <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-b-0">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $category->description ?? __('Не указано') }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $category->recipes->count() }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('dish-categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ __('Редактировать') }}</a>

                                                <form method="POST" action="{{ route('dish-categories.destroy', $category) }}" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-3 font-medium" onclick="return confirm('{{ __('Удалить категорию?') }}')">{{ __('Удалить') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('Категории не найдены') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
