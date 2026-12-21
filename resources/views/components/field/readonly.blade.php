@props([
    'label',
    'value' => '-',
    'help' => null,
])

<div class="space-y-1">
    <span class="block text-sm font-medium text-gray-700">{{ $label }}</span>
    <div class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 bg-gray-50 text-gray-800">
        {{ $value ?: '-' }}
    </div>
    @if ($help)<p class="text-xs text-gray-500">{{ $help }}</p>@endif
</div>
