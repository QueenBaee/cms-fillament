@props(['title', 'subtitle' => null, 'centered' => false])

<div class="{{ $centered ? 'text-center' : '' }} mb-8">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-tight">{{ $title }}</h2>
    @if($subtitle)
        <p class="mt-2 text-gray-500 text-base sm:text-lg max-w-2xl {{ $centered ? 'mx-auto' : '' }}">{{ $subtitle }}</p>
    @endif
</div>
