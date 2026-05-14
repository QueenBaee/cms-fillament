@extends('layouts.app')

@section('title', 'Produk & Layanan')
@section('meta_description', 'Temukan layanan sewa genset, perawatan, dan penjualan unit genset terbaik dari ' . \App\Models\Setting::get('company_name') . '.')

@section('content')

{{-- Page header --}}
<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :links="[['label' => 'Produk & Layanan']]"/>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">Produk & Layanan</h1>
        <p class="mt-2 text-gray-500">Solusi daya listrik lengkap untuk berbagai kebutuhan bisnis Anda.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Category filter --}}
    @if($categories->count())
    <div class="flex flex-wrap gap-2 mb-10">
        <a href="{{ route('products.index') }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ !$activeCategory ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ $activeCategory?->id === $cat->id ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    {{-- Products grid --}}
    @if($products->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product"/>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="text-lg font-medium">Belum ada produk di kategori ini.</p>
        </div>
    @endif
</div>

@endsection
