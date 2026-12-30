@extends('layouts.app')

@php
    $tel = 'tel:+' . $company['phone_link'];
    $heroSlides = \App\Helpers\SiteImages::heroSlides();
    $hero = $heroSlides[0];
    $fitting = \App\Helpers\SiteImages::homeWhy();
    $roadside = \App\Helpers\SiteImages::homeCoverage();
@endphp

@push('head')
<link rel="preload" as="image" href="{{ $hero['src'] }}" fetchpriority="high">
@endpush

@section('content')
<section class="hero-wheelz" aria-labelledby="home-heading" x-data="heroSlides({{ count($heroSlides) }})" @mouseenter="pause()" @mouseleave="resume()">
    <div class="hero-slides" aria-hidden="true">
        @foreach($heroSlides as $index => $slide)
        <img src="{{ $slide['src'] }}"
             alt=""
             class="hero-photo{{ $index === 0 ? ' is-active' : '' }}"
             :class="{ 'is-active': active === {{ $index }} }"
             style="object-position: {{ $slide['focus'] }}"
             width="2400"
             height="1345"
             @if($index === 0) fetchpriority="high" @else loading="lazy" @endif
             decoding="async">
        @endforeach
    </div>
    <p class="sr-only">{{ $hero['alt'] }}</p>
    <div class="hero-veil" aria-hidden="true"></div>
    <div class="container-site relative z-10 flex min-h-[calc(100vh-7.25rem)] flex-col justify-end py-16 lg:justify-center lg:py-24">
        <p class="inline-flex w-fit items-center gap-2 rounded-full bg-lime-500 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-brand-500">
            {{ $company['availability'] }}
        </p>
        <h1 id="home-heading" class="mt-6 max-w-3xl font-display text-5xl font-semibold leading-[0.95] tracking-tight text-balance sm:text-6xl lg:text-7xl">
            Flat tyre? We bring the workshop to you.
        </h1>
        <p class="mt-6 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
            Fix My Wheelz fits, repairs and replaces tyres at the roadside, on the driveway or at work. One call, a clear quote, and a fitter who arrives with the right kit.
        </p>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <x-call-button />
            <a href="{{ route('quote') }}" class="btn-outline-light">Get a quote</a>
        </div>
        <dl class="mt-12 grid max-w-2xl grid-cols-3 gap-4 rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
            @foreach($stats as $stat)
            <div>
                <dt class="font-display text-2xl font-semibold leading-none sm:text-3xl">{{ $stat['value'] }}{{ $stat['suffix'] ?? '' }}</dt>
                <dd class="mt-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-white/70">{{ $stat['label'] }}</dd>
            </div>
            @endforeach
        </dl>
        @if(count($heroSlides) > 1)
        <div class="hero-dots" role="tablist" aria-label="Hero photographs">
            @foreach($heroSlides as $index => $slide)
            <button type="button"
                    class="hero-dot"
                    :class="{ 'is-active': active === {{ $index }} }"
                    @click="go({{ $index }})"
                    :aria-selected="active === {{ $index }} ? 'true' : 'false'"
                    aria-label="Show photograph {{ $index + 1 }}"></button>
            @endforeach
        </div>
        @endif
    </div>
</section>

<section class="bg-paper" id="services" aria-labelledby="services-heading">
    <div class="container-site section-padding">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-label">Mobile services</p>
                <h2 id="services-heading" class="section-title">Tyre help that travels to the vehicle</h2>
                <p class="section-subtitle">Emergency callouts, replacements, puncture repairs and the extra jobs that get a wheel turning again.</p>
            </div>
            <a href="{{ route('services') }}" class="btn-outline shrink-0">View all services</a>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($services as $service)
            @php $photo = \App\Helpers\SiteImages::forService($service['slug']); @endphp
            <a href="{{ route('services.show', $service['slug']) }}" class="service-card group">
                <span class="relative block aspect-[16/11] overflow-hidden bg-ink-100">
                    <img src="{{ $photo['src'] }}"
                         alt="{{ $photo['alt'] }}"
                         class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                         style="object-position: {{ $photo['focus'] }}"
                         width="800"
                         height="560"
                         loading="lazy"
                         decoding="async">
                </span>
                <span class="flex flex-1 flex-col p-5">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-500">{{ $service['category'] }}</span>
                    <span class="mt-2 font-display text-2xl font-semibold leading-tight text-ink-950">{{ $service['title'] }}</span>
                    <span class="mt-2 text-sm leading-relaxed text-ink-600">{{ $service['short_description'] }}</span>
                    <span class="mt-4 text-sm font-semibold text-brand-500">See the service</span>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-white" id="why-us" aria-labelledby="why-heading">
    <div class="container-site section-padding">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <div class="relative overflow-hidden rounded-[2rem] lg:col-span-5">
                <img src="{{ $fitting['src'] }}"
                     alt="{{ $fitting['alt'] }}"
                     class="aspect-[4/5] w-full object-cover"
                     style="object-position: {{ $fitting['focus'] }}"
                     width="900"
                     height="1120"
                     loading="lazy"
                     decoding="async">
            </div>
            <div class="lg:col-span-7">
                <p class="section-label">Why drivers call</p>
                <h2 id="why-heading" class="section-title">Prepared kit. Clear pricing. Work done where you are.</h2>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @foreach($whyUs as $point)
                    <article class="why-tile">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-lime-500 text-brand-500" aria-hidden="true">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <p class="mt-4 text-base leading-relaxed text-ink-800">{{ $point }}</p>
                    </article>
                    @endforeach
                </div>
                <a href="{{ route('about-us') }}" class="btn-dark mt-8">About Fix My Wheelz</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-brand-500 text-white" id="how-it-works" aria-labelledby="process-heading">
    <div class="container-site section-padding">
        <div class="max-w-2xl">
            <p class="section-label !text-lime-500">How it works</p>
            <h2 id="process-heading" class="section-title text-white">Four steps from a stuck vehicle to the road again</h2>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/75 sm:text-lg">
                The visit stays simple: you tell us the location, we travel with the kit, and the tyre is repaired or replaced where the vehicle already is.
            </p>
        </div>
        <div class="journey mt-14">
            <div class="journey-line hidden lg:block" aria-hidden="true"></div>
            <ol class="grid gap-8 lg:grid-cols-4">
                @foreach(array_values($process) as $moment)
                <li class="relative rounded-3xl border border-white/10 bg-white/5 p-6">
                    <span class="relative z-10 grid h-14 w-14 place-items-center rounded-full bg-lime-500 font-display text-xl font-semibold text-brand-500">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="mt-5 grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-lime-500" aria-hidden="true">
                        <i class="fa-solid {{ $moment['icon'] }}"></i>
                    </span>
                    <h3 class="mt-4 font-display text-2xl font-semibold leading-tight">{{ $moment['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/70">{{ $moment['description'] }}</p>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="bg-paper" id="service-area" aria-labelledby="coverage-heading">
    <div class="container-site section-padding">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-6">
                <p class="section-label">Coverage</p>
                <h2 id="coverage-heading" class="section-title">Roadside, home or work. We come to you.</h2>
                <p class="section-subtitle">
                    {{ $company['address'] }}. Call with the location and we confirm whether we can attend, then give an arrival estimate. Typical arrival is often around 30–60 minutes, depending on traffic and demand.
                </p>
                <ul class="mt-8 flex flex-wrap gap-2">
                    @foreach($towns as $town)
                    <li>
                        <a href="{{ route('locations.show', $town['slug']) }}" class="inline-flex rounded-full border border-brand-500 px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-brand-500 hover:bg-brand-500 hover:text-white">{{ $town['name'] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="relative overflow-hidden rounded-[2rem] lg:col-span-6">
                <img src="{{ $roadside['src'] }}"
                     alt="{{ $roadside['alt'] }}"
                     class="aspect-[5/4] w-full object-cover"
                     style="object-position: {{ $roadside['focus'] }}"
                     width="1200"
                     height="960"
                     loading="lazy"
                     decoding="async">
            </div>
        </div>
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            <article class="why-tile">
                <h3 class="font-display text-2xl font-semibold">Roadside</h3>
                <p class="mt-3 text-sm leading-relaxed text-ink-600">If the vehicle can be worked on safely where it has stopped, we attend there.</p>
            </article>
            <article class="why-tile">
                <h3 class="font-display text-2xl font-semibold">Home</h3>
                <p class="mt-3 text-sm leading-relaxed text-ink-600">Driveway callouts for a flat found before you set off.</p>
            </article>
            <article class="why-tile">
                <h3 class="font-display text-2xl font-semibold">Work</h3>
                <p class="mt-3 text-sm leading-relaxed text-ink-600">We come to a workplace or another location you can describe clearly on the phone.</p>
            </article>
        </div>
    </div>
</section>

@if(count($jobImages))
<section class="bg-white" id="recent-jobs" aria-labelledby="jobs-heading">
    <div class="container-site section-padding">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-label">Our work</p>
                <h2 id="jobs-heading" class="section-title">Wheels, tools and the vehicles we look after</h2>
            </div>
            <p class="max-w-md text-base leading-relaxed text-ink-600">A look at the kind of fitting, workshop and roadside work this service is built around.</p>
        </div>
        <div class="gallery-mosaic mt-10">
            @foreach($jobImages as $image)
            <figure class="relative min-h-[14rem] overflow-hidden rounded-3xl bg-ink-100">
                <img src="{{ $image['src'] }}"
                     alt="{{ $image['alt'] }}"
                     class="absolute inset-0 h-full w-full object-cover"
                     style="object-position: {{ $image['focus'] ?? 'center' }}"
                     width="900"
                     height="700"
                     loading="lazy"
                     decoding="async">
            </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bg-lime-500 text-brand-500" id="emergency-cta" aria-labelledby="cta-heading">
    <div class="container-site flex flex-col gap-8 py-16 lg:flex-row lg:items-end lg:justify-between lg:py-20">
        <div class="max-w-2xl">
            <h2 id="cta-heading" class="font-display text-4xl font-semibold leading-[0.95] sm:text-6xl text-balance">
                Stuck with a damaged tyre?
            </h2>
            <p class="mt-5 max-w-lg text-brand-700">
                Call the desk. Tell us the location and the vehicle. We confirm the options before we set off.
            </p>
        </div>
        <div class="shrink-0">
            <x-call-button invert />
            <p class="mt-4 text-xs font-semibold uppercase tracking-[0.18em]">{{ $company['availability'] }}</p>
        </div>
    </div>
</section>

<x-quote-form id="quote" />

<section class="bg-white" id="faq" aria-labelledby="faq-heading">
    <div class="container-site section-padding">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <p class="section-label">Questions</p>
                <h2 id="faq-heading" class="section-title">Useful answers before you call</h2>
            </div>
            <p class="max-w-md text-base leading-relaxed text-ink-600 lg:col-span-5">
                These are the questions we hear most. If the tyre has already failed, skip the list and ring us.
            </p>
        </div>
        <div class="mt-12 grid gap-4 sm:grid-cols-2">
            @foreach($faqs as $faqItem)
            <article class="why-tile {{ $loop->last ? 'sm:col-span-2' : '' }}">
                <h3 class="font-display text-2xl font-semibold leading-tight text-ink-950">{{ $faqItem['question'] }}</h3>
                <p class="mt-4 text-base leading-relaxed text-ink-600">{{ $faqItem['answer'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
