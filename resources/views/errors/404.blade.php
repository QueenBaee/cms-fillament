@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <div class="text-8xl font-bold text-brand-100 mb-4 select-none">404</div>
        <h1 class="text-2xl font-bold text-gray-900 mb-3">Halaman Tidak Ditemukan</h1>
        <p class="text-gray-500 mb-8">Halaman yang Anda cari tidak ada atau telah dipindahkan. Silakan kembali ke beranda.</p>
        <div class="flex flex-wrap justify-center gap-3">
            <x-cta-button href="{{ route('home') }}">Kembali ke Beranda</x-cta-button>
            <x-cta-button href="{{ route('contact') }}" variant="secondary">Hubungi Kami</x-cta-button>
        </div>
    </div>
</div>
@endsection
