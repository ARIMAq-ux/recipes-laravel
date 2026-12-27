@props(['rating' => 0])

<div class="flex items-center gap-1 text-yellow-400 text-sm">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $rating)
            <span>★</span>
        @else
            <span class="text-gray-300">☆</span>
        @endif
    @endfor
    <span class="ml-1 text-gray-500">{{ (string) $rating }}</span>
</div>
