@extends('layouts.app')

@section('content')
<x-page-hero
    :title="'Mobile tyres in '.$town['name']"
    :image="$image['src']"
    :image-alt="$image['alt']"
    image-focus="24% 58%"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Locations', 'url' => route('locations')],
        ['label' => $town['name'], 'url' => route('locations.show', $town['slug'])],
    ]"
>
    {{ $town['summary'] }}
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid gap-12 lg:grid-cols-12">
            <aside class="order-2 lg:col-span-4">
                <div class="rounded-3xl bg-brand-500 p-6 text-white lg:sticky lg:top-32">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-400">{{ $town['county'] }}</p>
                    <h2 class="mt-3 font-display text-4xl uppercase leading-none">Call for {{ $town['name'] }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-white/70">Tell us where the vehicle is. Pricing is confirmed before we set off. {{ config('company.availability') }}.</p>
                    <x-call-button class="mt-6 w-full" />
                    <a href="{{ route('quote') }}" class="btn-outline-light mt-3 w-full">Request a quote</a>
                </div>
            </aside>

            <div class="order-1 space-y-12 lg:col-span-8 lg:space-y-16">
                <div>
                    <p class="section-label">The visit</p>
                    <h2 class="section-title">We come to the vehicle in {{ $town['name'] }}.</h2>
                    <div class="mt-6 max-w-2xl space-y-4 text-base leading-relaxed text-ink-700 sm:text-lg">
                        <p>{{ $town['summary'] }}</p>
                        <p>Emergency replacement, puncture repair, locking-nut removal and wheel swaps are carried out on the spot. Cars, electric vehicles, vans and 4x4s are covered.</p>
                    </div>
                </div>

                <div>
                    <h2 class="font-display text-4xl uppercase leading-none">Nearest motorways</h2>
                    <ul class="mt-6 divide-y divide-stone border-y border-stone">
                        @foreach($motorways as $motorway)
                        <li class="grid gap-2 py-5 sm:grid-cols-[6rem_1fr] sm:items-baseline sm:gap-6">
                            <span class="font-display text-3xl uppercase text-brand-500">{{ $motorway['name'] }}</span>
                            <span class="text-sm leading-relaxed text-ink-700">{{ $motorway['summary'] }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('locations') }}#motorways" class="mt-6 inline-flex text-xs font-semibold uppercase tracking-[0.16em] text-ink-700 hover:text-brand-500">All motorways we cover</a>
                </div>

                <div>
                    <h2 class="font-display text-4xl uppercase leading-none">What we can do there</h2>
                    <ul class="mt-6 divide-y divide-stone border-y border-stone">
                        <li class="py-4"><a href="{{ route('services.show', 'emergency-callout') }}" class="hover:text-brand-500">Emergency callout</a></li>
                        <li class="py-4"><a href="{{ route('services.show', 'tyre-replacement') }}" class="hover:text-brand-500">Tyre replacement</a></li>
                        <li class="py-4"><a href="{{ route('services.show', 'puncture-repairs') }}" class="hover:text-brand-500">Puncture repairs</a></li>
                        <li class="py-4"><a href="{{ route('services.show', 'locking-nut-removal') }}" class="hover:text-brand-500">Locking nut removal</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white" aria-labelledby="other-locations-heading">
    <div class="container-site section-padding">
        <p class="section-label">Also covered</p>
        <h2 id="other-locations-heading" class="section-title">Other locations</h2>
        <ul class="mt-10 flex flex-wrap gap-3">
            @foreach($others as $place)
            <li>
                <a href="{{ route('locations.show', $place['slug']) }}" class="inline-flex border border-ink-950 px-4 py-3 font-display text-xl uppercase leading-none transition hover:bg-ink-950 hover:text-white">{{ $place['name'] }}</a>
            </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
