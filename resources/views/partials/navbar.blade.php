@php
    $companyName = \App\Models\Setting::get('company_name', config('app.name'));
    $logo        = \App\Models\Setting::get('logo');
    $whatsapp    = \App\Models\Setting::get('whatsapp');

    $navLinks = [
        ['label' => 'Beranda',  'route' => 'home'],
        ['label' => 'Produk',   'route' => 'products.index'],
        ['label' => 'Artikel',  'route' => 'articles.index'],
        ['label' => 'Tentang',  'route' => 'pages.show', 'param' => 'tentang-kami'],
        ['label' => 'Kontak',   'route' => 'contact'],
    ];
@endphp

<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo / Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                @if($logo)
                    <img src="{{ Storage::url($logo) }}" alt="{{ $companyName }}" class="h-10 w-auto object-contain">
                @else
                    <span class="text-xl font-bold text-brand-700 leading-tight">{{ $companyName }}</span>
                @endif
            </a>

            {{-- Desktop nav --}}
            <div class="hidden md:flex items-center gap-6">
                @foreach($navLinks as $link)
                    @php
                        $url = isset($link['param'])
                            ? route($link['route'], $link['param'])
                            : route($link['route']);
                        $active = request()->url() === $url;
                    @endphp
                    <a href="{{ $url }}"
                       class="text-sm font-medium transition-colors {{ $active ? 'text-brand-700 border-b-2 border-brand-600 pb-0.5' : 'text-gray-600 hover:text-brand-700' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}"
                       target="_blank" rel="noopener"
                       class="ml-2 inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                @endif
            </div>

            {{-- Mobile hamburger --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-md text-gray-600 hover:text-brand-700 hover:bg-gray-100 transition-colors" aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-gray-100 mt-1">
            <div class="flex flex-col gap-1 pt-3">
                @foreach($navLinks as $link)
                    @php
                        $url = isset($link['param'])
                            ? route($link['route'], $link['param'])
                            : route($link['route']);
                        $active = request()->url() === $url;
                    @endphp
                    <a href="{{ $url }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $active ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50 hover:text-brand-700' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                       class="mt-2 mx-3 flex items-center justify-center gap-2 bg-green-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                        WhatsApp Kami
                    </a>
                @endif
            </div>
        </div>
    </nav>
</header>
