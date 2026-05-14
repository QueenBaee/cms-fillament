@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt ?: strip_tags(substr($article->content, 0, 160)))

@section('og_tags')
<meta property="og:title" content="{{ $article->title }}">
<meta property="og:description" content="{{ $article->excerpt }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url()->current() }}">
@if($article->featured_image)
<meta property="og:image" content="{{ Storage::url($article->featured_image) }}">
@endif
@if($article->published_at)
<meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
@endif
@endsection

@section('content')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <x-breadcrumb :links="[
        ['label' => 'Artikel', 'url' => route('articles.index')],
        ['label' => $article->title],
    ]"/>

    {{-- Meta --}}
    <div class="flex flex-wrap items-center gap-3 mt-6 mb-4">
        @if($article->category)
            <a href="{{ route('articles.index', ['kategori' => $article->category->slug]) }}"
               class="text-xs font-semibold text-brand-600 bg-brand-50 px-3 py-1 rounded-full hover:bg-brand-100 transition-colors">
                {{ $article->category->name }}
            </a>
        @endif
        @if($article->published_at)
            <span class="text-sm text-gray-400">
                {{ $article->published_at->translatedFormat('d F Y') }}
            </span>
        @endif
    </div>

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight mb-6">
        {{ $article->title }}
    </h1>

    {{-- Featured image --}}
    @if($article->featured_image)
    <div class="rounded-2xl overflow-hidden mb-8 aspect-video">
        <img src="{{ Storage::url($article->featured_image) }}"
             alt="{{ $article->title }}"
             class="w-full h-full object-cover">
    </div>
    @endif

    {{-- Excerpt --}}
    @if($article->excerpt)
    <p class="text-lg text-gray-600 leading-relaxed mb-8 border-l-4 border-brand-200 pl-4 italic">
        {{ $article->excerpt }}
    </p>
    @endif

    {{-- Content --}}
    <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed
                [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-gray-900 [&_h2]:mt-8 [&_h2]:mb-4
                [&_h3]:text-xl [&_h3]:font-semibold [&_h3]:text-gray-900 [&_h3]:mt-6 [&_h3]:mb-3
                [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ul]:my-4
                [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2 [&_ol]:my-4
                [&_p]:mb-5 [&_strong]:font-semibold [&_blockquote]:border-l-4 [&_blockquote]:border-brand-300
                [&_blockquote]:pl-4 [&_blockquote]:italic [&_blockquote]:text-gray-600 [&_blockquote]:my-6
                [&_a]:text-brand-600 [&_a]:underline [&_a:hover]:text-brand-700">
        {!! $article->content !!}
    </div>

    {{-- Share / back --}}
    <div class="mt-10 pt-8 border-t border-gray-200 flex items-center justify-between flex-wrap gap-4">
        <a href="{{ route('articles.index') }}" class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Artikel
        </a>
        @if(\App\Models\Setting::get('whatsapp'))
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}?text={{ urlencode('Saya membaca artikel ini: ' . $article->title . ' - ' . url()->current()) }}"
           target="_blank" rel="noopener"
           class="flex items-center gap-2 text-sm font-medium text-green-600 hover:text-green-700 transition-colors">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Bagikan via WhatsApp
        </a>
        @endif
    </div>
</div>

{{-- Related articles --}}
@if($relatedArticles->count())
<div class="bg-gray-50 border-t border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading title="Artikel Terkait"/>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedArticles as $related)
                <x-article-card :article="$related"/>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
