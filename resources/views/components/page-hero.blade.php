@props([
    'title',
    'breadcrumb' => [],
    'image' => null,
    'imageAlt' => '',
    'imageFocus' => 'center',
])

<section class="relative overflow-hidden bg-brand-500 text-white">
    @if($image)
    <img src="{{ $image }}"
         alt="{{ $imageAlt }}"
         class="absolute inset-0 h-full w-full object-cover"
         style="object-position: {{ $imageFocus }}"
         width="1600"
         height="1000"
         decoding="async">
    <div class="absolute inset-0 bg-brand-500/80" aria-hidden="true"></div>
    @endif

    <div class="container-site relative z-10 py-16 sm:py-20 lg:py-24">
        @if(count($breadcrumb))
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/55">
                @foreach($breadcrumb as $item)
                    @if($loop->last)
                    <li class="text-lime-500" aria-current="page">{{ $item['label'] }}</li>
                    @else
                    <li class="flex items-center gap-2">
                        <a href="{{ $item['url'] }}" class="hover:text-white">{{ $item['label'] }}</a>
                        <span aria-hidden="true">/</span>
                    </li>
                    @endif
                @endforeach
            </ol>
        </nav>
        @endif
        <h1 class="mt-4 max-w-3xl font-display text-4xl font-semibold leading-[1.05] tracking-tight text-balance sm:text-6xl">{{ $title }}</h1>
        @if($slot->isNotEmpty())
        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">{{ $slot }}</p>
        @endif
    </div>
</section>

@if(count($breadcrumb))
@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect($breadcrumb)->values()->map(fn ($item, $index) => [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'name' => $item['label'],
        'item' => $item['url'],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@endif
