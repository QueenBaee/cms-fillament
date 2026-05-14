<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $siteName    = \App\Models\Setting::get('company_name', config('app.name'));
        $pageTitle   = trim(View::yieldContent('title'));
        $fullTitle   = $pageTitle ? "{$pageTitle} — {$siteName}" : $siteName;
        $metaDesc    = trim(View::yieldContent('meta_description'))
                        ?: \App\Models\Setting::get('meta_description', '');
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ Str::limit($metaDesc, 160) }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph defaults (pages override via @section('og_tags')) --}}
    @hasSection('og_tags')
        @yield('og_tags')
    @endif
    @unless(View::hasSection('og_tags'))
        <meta property="og:title" content="{{ $fullTitle }}">
        <meta property="og:description" content="{{ Str::limit($metaDesc, 160) }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ $siteName }}">
        @if(\App\Models\Setting::get('logo'))
            <meta property="og:image" content="{{ Storage::url(\App\Models\Setting::get('logo')) }}">
        @endif
    @endunless

    <meta name="robots" content="index, follow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn  = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', () => menu.classList.toggle('hidden'));
            }
        });
    </script>
</body>
</html>
