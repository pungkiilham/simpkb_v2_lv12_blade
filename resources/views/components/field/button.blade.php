@props([
    'variant' => 'primary', // primary | secondary | danger | success
    'type' => 'button',
    'loading' => null,   // nama method Livewire untuk wire:loading target
])

@php
    $styles = [
        'primary' => 'text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700',
        'secondary' => 'text-gray-700 bg-white border border-gray-200 hover:bg-gray-50',
        'danger' => 'text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800',
        'success' => 'text-white bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800',
    ][$variant] ?? $styles['primary'];
@endphp

<button type="{{ $type }}"
    @if ($loading) wire:loading.attr="disabled" wire:target="{{ $loading }}" @endif
    class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium rounded-lg transition-all shadow-sm
           disabled:opacity-50 disabled:cursor-not-allowed {{ $styles }}">
    {{ $slot }}
</button>
