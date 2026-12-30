@extends('layouts.app')

@php
    $tel = 'tel:+' . config('company.phone_link');
    $hero = \App\Helpers\SiteImages::find('torque');
@endphp

@section('content')
<x-page-hero
    title="Services"
    :image="$hero['src']"
    :image-alt="$hero['alt']"
    :image-focus="$hero['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Services', 'url' => route('services')],
    ]"
>
    Mobile fitting, repairs and roadside tyre help. Every service below is work we already carry out at the vehicle.
</x-page-hero>

<section class="bg-paper" aria-labelledby="service-list-heading">
    <div class="container-site section-padding">
        <h2 id="service-list-heading" class="sr-only">Service list</h2>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach($services as $service)
            @php $photo = \App\Helpers\SiteImages::forService($service['slug']); @endphp
            <article class="service-card">
                <a href="{{ route('services.show', $service['slug']) }}" class="relative block aspect-[16/10] overflow-hidden bg-ink-100" aria-label="{{ $service['title'] }}">
                    <img src="{{ $photo['src'] }}"
                         alt="{{ $photo['alt'] }}"
                         class="absolute inset-0 h-full w-full object-cover"
                         style="object-position: {{ $photo['focus'] }}"
                         width="960"
                         height="600"
                         loading="lazy"
                         decoding="async">
                </a>
                <div class="flex flex-1 flex-col p-6">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-500">{{ $service['category'] }}</p>
                    <h3 class="mt-2 font-display text-3xl font-semibold leading-tight text-ink-950">
                        <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-brand-500">{{ $service['title'] }}</a>
                    </h3>
                    <p class="mt-3 text-base leading-relaxed text-ink-600">{{ $service['short_description'] }}</p>
                    <a href="{{ route('services.show', $service['slug']) }}" class="btn-outline mt-6 self-start">Details</a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-lime-500 text-brand-500">
    <div class="container-site flex flex-col gap-6 py-14 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="font-display text-4xl font-semibold leading-tight sm:text-5xl">Need one of these now?</h2>
        <x-call-button class="shrink-0" />
    </div>
</section>
@endsection
