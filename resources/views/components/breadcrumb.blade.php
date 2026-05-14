@props(['links' => []])
{{-- $links = [['label' => 'Home', 'url' => '/'], ['label' => 'Produk', 'url' => '/produk'], ['label' => 'Detail']] --}}

<nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-sm text-gray-500 flex-wrap">
    <a href="{{ route('home') }}" class="hover:text-brand-600 transition-colors">Beranda</a>

    @foreach($links as $link)
        <svg class="w-3.5 h-3.5 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>

        @if(!empty($link['url']))
            <a href="{{ $link['url'] }}" class="hover:text-brand-600 transition-colors">{{ $link['label'] }}</a>
        @else
            <span class="text-gray-800 font-medium">{{ $link['label'] }}</span>
        @endif
    @endforeach
</nav>
