@extends('layouts.app')

@php
    $tel = 'tel:+' . $company['phone_link'];
    $photo = \App\Helpers\SiteImages::find('machine');
@endphp

@section('content')
<x-page-hero
    title="About Fix My Wheelz"
    :image="$photo['src']"
    :image-alt="$photo['alt']"
    :image-focus="$photo['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'About', 'url' => route('about-us')],
    ]"
>
    A mobile tyre team for drivers who need the work done at the vehicle, without a trip to a garage they cannot reach.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="section-label">The company</p>
                <h2 class="section-title">Help that arrives with the tools already packed</h2>
                <div class="mt-6 max-w-2xl space-y-4 text-base leading-relaxed text-ink-700 sm:text-lg">
                    <p>
                        When a tyre fails, the useful help is the kind that comes to you. Fix My Wheelz fits and repairs at the roadside, at home and at work, then torques the wheel properly before you drive on.
                    </p>
                    <p>
                        The work covers cars, electric vehicles, vans and 4x4s. Quality tyres, including brands such as Goodyear, sit alongside budget and part-worn options where they are suitable. Pricing is quoted before we set off.
                    </p>
                    <p>
                        The desk is open day and night, including weekends and bank holidays. {{ $company['availability'] }}.
                    </p>
                </div>
            </div>
            <div class="why-tile lg:col-span-5">
                <h2 class="font-display text-3xl font-semibold">How we work</h2>
                <ul class="mt-6 space-y-4">
                    @foreach($whyUs as $point)
                    <li class="flex gap-3 text-ink-800">
                        <span class="mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-lime-500 text-xs text-brand-500" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                        <span>{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('team') }}" class="btn-outline mt-8">How the team attends</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-brand-500 text-white">
    <div class="container-site flex flex-col gap-6 py-16 sm:flex-row sm:items-end sm:justify-between">
        <h2 class="max-w-xl font-display text-4xl font-semibold leading-tight text-balance sm:text-5xl">Need a fitter at the vehicle?</h2>
        <x-call-button class="shrink-0" />
    </div>
</section>
@endsection
