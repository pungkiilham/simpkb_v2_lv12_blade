@props([
    'label',
    'name',
    'checked' => false,
    'help' => null,
    'disabled' => false,
])

@php
    $error = $errors->first($name);
@endphp

<div class="space-y-1">
    <span class="block text-sm font-medium text-gray-700">{{ $label }}</span>
    <label class="inline-flex items-center gap-2 cursor-pointer {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" value="1" @checked($checked) @disabled($disabled)
            {{ $attributes }}
            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500/20">
        <span class="text-sm text-gray-600">{{ $help ?: 'Aktif' }}</span>
    </label>
    @if ($error)<p class="text-xs text-red-600">{{ $error }}</p>@endif
</div>
