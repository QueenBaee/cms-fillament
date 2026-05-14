@props(['article'])

<a href="{{ route('articles.show', $article->slug) }}"
   class="group flex flex-col bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

    {{-- Image --}}
    <div class="aspect-video bg-gray-100 overflow-hidden">
        @if($article->featured_image)
            <img src="{{ Storage::url($article->featured_image) }}"
                 alt="{{ $article->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-50">
                <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex flex-col flex-1 p-5">
        <div class="flex items-center gap-2 mb-2">
            @if($article->category)
                <span class="text-xs font-medium text-brand-600 bg-brand-50 px-2 py-0.5 rounded-full">
                    {{ $article->category->name }}
                </span>
            @endif
            @if($article->published_at)
                <span class="text-xs text-gray-400">
                    {{ $article->published_at->translatedFormat('d M Y') }}
                </span>
            @endif
        </div>

        <h3 class="font-semibold text-gray-900 group-hover:text-brand-700 transition-colors leading-snug mb-2 line-clamp-2">
            {{ $article->title }}
        </h3>

        @if($article->excerpt)
            <p class="text-sm text-gray-500 leading-relaxed flex-1 line-clamp-3">
                {{ $article->excerpt }}
            </p>
        @endif

        <div class="mt-4 flex items-center text-sm font-medium text-brand-600 group-hover:text-brand-700">
            Baca Selengkapnya
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </div>
</a>
