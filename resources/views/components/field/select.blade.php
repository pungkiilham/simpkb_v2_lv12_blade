@props([
    'label',
    'name',
    'options' => [],   // [value => label] atau Collection
    'selected' => '',
    'required' => false,
    'help' => null,
    'placeholder' => null,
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
    <select id="{{ $name }}" name="{{ $name }}"
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        {{ $attributes }}
        class="w-full text-sm border rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20
               {{ $error ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}
               {{ $disabled ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}">
        @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $val => $lbl)
            <option value="{{ $val }}" @selected((string) $selected === (string) $val)>{{ $lbl }}</option>
        @endforeach
    </select>
    @if ($help)<p class="text-xs text-gray-500">{{ $help }}</p>@endif
    @if ($error)<p class="text-xs text-red-600">{{ $error }}</p>@endif
</div>
