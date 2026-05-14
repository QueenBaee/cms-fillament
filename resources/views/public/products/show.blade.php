@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->excerpt ?: strip_tags(substr($product->description, 0, 160)))

@section('og_tags')
<meta property="og:title" content="{{ $product->name }} — {{ \App\Models\Setting::get('company_name') }}">
<meta property="og:description" content="{{ $product->excerpt }}">
<meta property="og:type" content="product">
<meta property="og:url" content="{{ url()->current() }}">
@if($product->featured_image)
<meta property="og:image" content="{{ Storage::url($product->featured_image) }}">
@endif
@endsection

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <x-breadcrumb :links="[
        ['label' => 'Produk & Layanan', 'url' => route('products.index')],
        ['label' => $product->name],
    ]"/>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

        {{-- ── Images ── --}}
        <div>
            {{-- Main image --}}
            <div class="aspect-video rounded-2xl overflow-hidden bg-gray-100 mb-3">
                @if($product->featured_image)
                    <img id="main-img"
                         src="{{ Storage::url($product->featured_image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-brand-50">
                        <svg class="w-20 h-20 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Gallery thumbnails --}}
            @if($product->gallery && count($product->gallery))
            <div class="flex gap-2 flex-wrap">
                @if($product->featured_image)
                <button onclick="document.getElementById('main-img').src='{{ Storage::url($product->featured_image) }}'"
                        class="w-16 h-16 rounded-lg overflow-hidden border-2 border-brand-400 shrink-0">
                    <img src="{{ Storage::url($product->featured_image) }}" alt="" class="w-full h-full object-cover" loading="lazy">
                </button>
                @endif
                @foreach($product->gallery as $img)
                <button onclick="document.getElementById('main-img').src='{{ Storage::url($img) }}'"
                        class="w-16 h-16 rounded-lg overflow-hidden border-2 border-transparent hover:border-brand-400 transition-colors shrink-0">
                    <img src="{{ Storage::url($img) }}" alt="" class="w-full h-full object-cover" loading="lazy">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- ── Info ── --}}
        <div>
            @if($product->category)
                <span class="text-sm font-medium text-brand-600 uppercase tracking-wide">{{ $product->category->name }}</span>
            @endif

            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-2 mb-4 leading-tight">
                {{ $product->name }}
            </h1>

            @if($product->excerpt)
                <p class="text-lg text-gray-600 leading-relaxed mb-6 border-l-4 border-brand-200 pl-4">
                    {{ $product->excerpt }}
                </p>
            @endif

            {{-- Specifications --}}
            @if($product->specifications && count($product->specifications))
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Spesifikasi Teknis</h2>
                <div class="rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full text-sm">
                        @foreach($product->specifications as $key => $value)
                        <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                            <td class="px-4 py-2.5 font-medium text-gray-700 w-2/5">{{ $key }}</td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $value }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            @endif

            {{-- CTA --}}
            <div class="flex flex-wrap gap-3">
                <x-cta-button href="{{ route('contact') }}?produk={{ urlencode($product->name) }}">
                    Minta Penawaran
                </x-cta-button>
                @if(\App\Models\Setting::get('whatsapp'))
                <x-cta-button
                    href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}?text={{ urlencode('Halo, saya ingin menanyakan tentang: ' . $product->name) }}"
                    variant="whatsapp"
                    target="_blank">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Tanya via WhatsApp
                </x-cta-button>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Description ── --}}
    <div class="mt-12 max-w-4xl">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Deskripsi Lengkap</h2>
        <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed
                    [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-gray-900 [&_h2]:mt-6 [&_h2]:mb-3
                    [&_h3]:text-lg [&_h3]:font-semibold [&_h3]:text-gray-900 [&_h3]:mt-4 [&_h3]:mb-2
                    [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1
                    [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1
                    [&_p]:mb-4 [&_strong]:font-semibold [&_a]:text-brand-600 [&_a]:underline">
            {!! $product->description !!}
        </div>
    </div>

    {{-- ── Related products ── --}}
    @if($relatedProducts->count())
    <div class="mt-16">
        <x-section-heading title="Produk Terkait"/>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedProducts as $related)
                <x-product-card :product="$related"/>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
