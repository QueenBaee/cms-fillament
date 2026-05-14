@extends('layouts.app')

@section('title', 'Beranda')

@section('og_tags')
<meta property="og:title" content="Beranda — {{ \App\Models\Setting::get('company_name') }}">
<meta property="og:description" content="{{ \App\Models\Setting::get('meta_description') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url('/') }}">
@endsection

@section('content')

{{-- ── HERO ─────────────────────────────────────────────────────────────── --}}
<section class="relative bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <polygon points="0,100 100,0 100,100" fill="white"/>
        </svg>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 lg:py-36">
        <div class="max-w-3xl">
            <span class="inline-block bg-white/20 text-white text-xs font-semibold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                Solusi Daya Listrik Terpercaya
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                {{ \App\Models\Setting::get('tagline', 'Solusi Daya Listrik untuk Bisnis Anda') }}
            </h1>
            <p class="text-lg sm:text-xl text-brand-100 mb-8 leading-relaxed">
                {{ \App\Models\Setting::get('company_name') }} — penyedia layanan sewa genset, perawatan, dan penjualan unit genset terpercaya sejak 2005. Melayani seluruh Indonesia.
            </p>
            <div class="flex flex-wrap gap-4">
                <x-cta-button href="{{ route('products.index') }}">
                    Lihat Layanan Kami
                </x-cta-button>
                @if(\App\Models\Setting::get('whatsapp'))
                <x-cta-button href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}" variant="whatsapp" target="_blank">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Konsultasi Gratis
                </x-cta-button>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ── STATS BAR ────────────────────────────────────────────────────────── --}}
<section class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach([
                ['value' => '19+', 'label' => 'Tahun Pengalaman'],
                ['value' => '150+', 'label' => 'Unit Armada'],
                ['value' => '500+', 'label' => 'Klien Puas'],
                ['value' => '24/7', 'label' => 'Layanan Darurat'],
            ] as $stat)
            <div>
                <div class="text-3xl font-bold text-brand-700">{{ $stat['value'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── FEATURED PRODUCTS ────────────────────────────────────────────────── --}}
<section class="py-16 sm:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <x-section-heading
                title="Produk & Layanan Kami"
                subtitle="Solusi daya listrik lengkap untuk berbagai kebutuhan industri dan komersial."
            />
            <a href="{{ route('products.index') }}" class="hidden sm:flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 shrink-0 ml-4">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product"/>
            @endforeach
        </div>

        <div class="mt-8 text-center sm:hidden">
            <x-cta-button href="{{ route('products.index') }}" variant="secondary">Lihat Semua Produk</x-cta-button>
        </div>
    </div>
</section>

{{-- ── WHY US ───────────────────────────────────────────────────────────── --}}
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading
            title="Mengapa Memilih Kami?"
            subtitle="Kami berkomitmen memberikan solusi daya terbaik dengan standar profesional tertinggi."
            :centered="true"
        />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mt-10">
            @foreach([
                ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Terpercaya & Berpengalaman', 'desc' => 'Lebih dari 19 tahun melayani ratusan klien dari berbagai industri di seluruh Indonesia.'],
                ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Respons Cepat 24/7', 'desc' => 'Tim teknisi kami siap merespons kebutuhan darurat Anda kapan saja, termasuk hari libur.'],
                ['icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'title' => 'Teknisi Bersertifikat', 'desc' => 'Seluruh teknisi kami telah tersertifikasi dan terlatih langsung oleh produsen mesin terkemuka.'],
                ['icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Harga Transparan', 'desc' => 'Estimasi biaya diberikan sebelum pekerjaan dimulai. Tidak ada biaya tersembunyi.'],
                ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Jangkauan Nasional', 'desc' => 'Kantor di Jakarta, Semarang, dan Yogyakarta. Pengiriman ke seluruh Indonesia.'],
                ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'title' => 'Laporan Tertulis', 'desc' => 'Setiap kunjungan servis disertai laporan kondisi unit secara tertulis untuk dokumentasi Anda.'],
            ] as $item)
            <div class="flex gap-4">
                <div class="shrink-0 w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-1">{{ $item['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── LATEST ARTICLES ──────────────────────────────────────────────────── --}}
@if($latestArticles->count())
<section class="py-16 sm:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <x-section-heading
                title="Artikel Terbaru"
                subtitle="Tips, panduan, dan referensi proyek dari tim kami."
            />
            <a href="{{ route('articles.index') }}" class="hidden sm:flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 shrink-0 ml-4">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestArticles as $article)
                <x-article-card :article="$article"/>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── CONTACT CTA ──────────────────────────────────────────────────────── --}}
<section class="py-16 sm:py-20 bg-brand-700 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Butuh Genset Sekarang?</h2>
        <p class="text-brand-100 text-lg mb-8">Hubungi kami untuk konsultasi gratis dan penawaran terbaik. Tim kami siap membantu 24 jam.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <x-cta-button href="{{ route('contact') }}" variant="secondary" class="border-white text-white hover:bg-white hover:text-brand-700">
                Kirim Permintaan
            </x-cta-button>
            @if(\App\Models\Setting::get('whatsapp'))
            <x-cta-button href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}" variant="whatsapp" target="_blank">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                WhatsApp Sekarang
            </x-cta-button>
            @endif
        </div>
    </div>
</section>

@endsection
