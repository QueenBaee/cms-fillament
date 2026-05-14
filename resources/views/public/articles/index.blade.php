@extends('layouts.app')

@section('title', 'Artikel')
@section('meta_description', 'Baca artikel, tips, dan referensi proyek terbaru dari ' . \App\Models\Setting::get('company_name') . '.')

@section('content')

<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :links="[['label' => 'Artikel']]"/>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">Artikel</h1>
        <p class="mt-2 text-gray-500">Tips, panduan, dan referensi proyek dari tim kami.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Category filter --}}
    @if($categories->count())
    <div class="flex flex-wrap gap-2 mb-10">
        <a href="{{ route('articles.index') }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ !$activeCategory ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('articles.index', ['kategori' => $cat->slug]) }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ $activeCategory?->id === $cat->id ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    @if($articles->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <x-article-card :article="$article"/>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($articles->hasPages())
        <div class="mt-10">
            {{ $articles->appends(request()->query())->links() }}
        </div>
        @endif
    @else
        <div class="text-center py-20 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            <p class="text-lg font-medium">Belum ada artikel.</p>
        </div>
    @endif
</div>

@endsection
