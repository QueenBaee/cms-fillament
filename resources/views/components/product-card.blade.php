@props(['product'])

<a href="{{ route('products.show', $product->slug) }}"
   class="group flex flex-col bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

    {{-- Image --}}
    <div class="aspect-video bg-gray-100 overflow-hidden">
        @if($product->featured_image)
            <img src="{{ Storage::url($product->featured_image) }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-brand-50">
                <svg class="w-12 h-12 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex flex-col flex-1 p-5">
        @if($product->category)
            <span class="text-xs font-medium text-brand-600 uppercase tracking-wide mb-1">
                {{ $product->category->name }}
            </span>
        @endif

        <h3 class="font-semibold text-gray-900 group-hover:text-brand-700 transition-colors leading-snug mb-2">
            {{ $product->name }}
        </h3>

        @if($product->excerpt)
            <p class="text-sm text-gray-500 leading-relaxed flex-1 line-clamp-3">
                {{ $product->excerpt }}
            </p>
        @endif

        <div class="mt-4 flex items-center text-sm font-medium text-brand-600 group-hover:text-brand-700">
            Lihat Detail
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </div>
</a>
