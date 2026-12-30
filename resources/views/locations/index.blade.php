@extends('layouts.app')

@section('content')
<x-page-hero
    title="Locations"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Locations', 'url' => route('locations')],
    ]"
>
    Fix My Wheelz comes to the vehicle in these towns, and along the motorways that run between them.
</x-page-hero>

<section class="bg-paper" aria-labelledby="town-list-heading">
    <div class="container-site section-padding">
        <p class="section-label">Where we attend</p>
        <h2 id="town-list-heading" class="section-title">Towns we attend</h2>
        <p class="section-subtitle">
            Call with the location. We confirm we can attend, then bring the jack, the tools and the tyre to where the vehicle already stands.
        </p>

        <ul class="mt-12 grid gap-px bg-white sm:grid-cols-2 lg:grid-cols-3">
            @foreach($towns as $town)
            <li class="bg-paper">
                <a href="{{ route('locations.show', $town['slug']) }}" class="group flex h-full items-center justify-between gap-3 bg-paper px-5 py-4 transition hover:bg-ink-950 hover:text-white sm:min-h-[13.5rem] sm:flex-col sm:items-stretch sm:p-8">
                    <span class="hidden items-center justify-between text-[11px] font-semibold uppercase tracking-[0.2em] text-ink-500 group-hover:text-white/55 sm:flex">
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $town['county'] }}</span>
                    </span>
                    <span class="font-display text-2xl font-semibold uppercase leading-none sm:mt-8 sm:text-5xl">{{ $town['name'] }}</span>
                    <span class="flex shrink-0 items-center justify-between gap-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-500 sm:mt-6 sm:tracking-[0.18em]">
                        <span>{{ collect($town['motorways'])->map(fn ($slug) => strtoupper($slug))->implode(' · ') }}</span>
                        <i class="fa-solid fa-arrow-right transition group-hover:translate-x-1" aria-hidden="true"></i>
                    </span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="bg-ink-950 text-white" id="motorways" aria-labelledby="motorway-heading">
    <div class="grid lg:grid-cols-12">
        <div class="relative min-h-[18rem] lg:col-span-5 lg:min-h-[46rem]">
            <img src="{{ $image['src'] }}"
                 alt="{{ $image['alt'] }}"
                 class="absolute inset-0 h-full w-full object-cover"
                 style="object-position: {{ $image['focus'] }}"
                 width="900"
                 height="1400"
                 loading="lazy"
                 decoding="async">
        </div>
        <div class="flex flex-col justify-center px-5 py-16 sm:px-8 lg:col-span-7 lg:px-16 lg:py-24">
            <p class="section-label">Motorways near us</p>
            <h2 id="motorway-heading" class="section-title text-white">Motorway callouts</h2>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/70 sm:text-lg">
                A flat near a junction or on a driveway just off the road is the same visit. Tell us which road you are near.
            </p>
            <ol class="mt-12 border-t border-white/15">
                @foreach($motorways as $motorway)
                <li class="grid gap-3 border-b border-white/15 py-6 sm:grid-cols-[7rem_1fr] sm:gap-8">
                    <h3 class="font-display text-5xl uppercase leading-none text-brand-400">{{ $motorway['name'] }}</h3>
                    <p class="text-sm leading-relaxed text-white/75 sm:pt-2">{{ $motorway['summary'] }}</p>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="bg-lime-500 text-brand-500">
    <div class="container-site flex flex-col gap-8 py-16 lg:flex-row lg:items-end lg:justify-between">
        <h2 class="max-w-xl font-display text-4xl font-semibold leading-tight text-balance sm:text-5xl">Stopped in one of these towns?</h2>
        <x-call-button class="shrink-0" />
    </div>
</section>
@endsection
