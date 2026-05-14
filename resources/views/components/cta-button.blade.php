@props([
    'href'    => '#',
    'variant' => 'primary',  // primary | secondary | whatsapp
    'target'  => '_self',
])

@php
    $classes = match($variant) {
        'secondary' => 'inline-flex items-center gap-2 border-2 border-brand-600 text-brand-700 hover:bg-brand-600 hover:text-white font-semibold px-6 py-3 rounded-lg transition-colors',
        'whatsapp'  => 'inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg transition-colors',
        default     => 'inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors shadow-sm',
    };
@endphp

<a href="{{ $href }}" target="{{ $target }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
