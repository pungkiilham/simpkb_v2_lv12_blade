@props([
    'label',
    'name',
    'required' => false,
    'help' => null,
    'accept' => 'image/*',
    'disabled' => false,
])

@php
    $error = $errors->first($name);
@endphp

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
        @if ($required)<span class="text-red-500" title="Wajib diisi">*</span>@endif
    </label>
    <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $accept }}"
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes }}
        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50
               focus:outline-none focus:ring-2 focus:ring-blue-500/20
               {{ $error ? 'border-red-400 bg-red-50' : '' }}">
    @if ($help)<p class="text-xs text-gray-500">{{ $help }}</p>@endif
    @if ($error)<p class="text-xs text-red-600">{{ $error }}</p>@endif
</div>
