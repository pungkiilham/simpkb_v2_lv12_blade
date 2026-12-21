@props([
    'label',
    'name',
    'value' => '',
    'type' => 'text',
    'required' => false,
    'help' => null,
    'placeholder' => null,
    'maxlength' => null,
    'disabled' => false,
])

@php
    $error = $errors->first($name);
@endphp

<div class="space-y-1 {{ $attributes->get('wrapper_class', '') }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
        @if ($required)<span class="text-red-500" title="Wajib diisi">*</span>@endif
    </label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}"
        @if ($required) required @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($disabled) disabled @endif
        {{ $attributes }}
        class="w-full text-sm border rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20
               {{ $error ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}
               {{ $disabled ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}">
    @if ($help)<p class="text-xs text-gray-500">{{ $help }}</p>@endif
    @if ($error)<p class="text-xs text-red-600">{{ $error }}</p>@endif
</div>
