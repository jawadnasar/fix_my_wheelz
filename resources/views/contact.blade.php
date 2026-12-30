@extends('layouts.app')

@php
    $tel = 'tel:+' . $company['phone_link'];
    $hasEmail = !empty($company['email']);
    $photo = \App\Helpers\SiteImages::find('tread');
@endphp

@section('content')
<x-page-hero
    title="Contact"
    :image="$photo['src']"
    :image-alt="$photo['alt']"
    :image-focus="$photo['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Contact', 'url' => route('contact')],
    ]"
>
    A failed tyre is a phone call. Use the form when the job can wait for a reply.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid items-start gap-10 lg:grid-cols-12">
            <div class="why-tile space-y-8 lg:col-span-5">
                <div>
                    <p class="section-label">Call first</p>
                    <a href="{{ $tel }}" class="call-number mt-3 flex-wrap font-display text-3xl font-semibold leading-none text-ink-950 sm:text-5xl">
                        <span class="call-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                        {{ $company['phone'] }}
                    </a>
                    <p class="mt-4 text-sm uppercase tracking-[0.16em] text-ink-500">{{ $company['availability'] }}</p>
                </div>
                <dl class="divide-y divide-stone border-y border-stone">
                    <div class="py-4">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-500">Where we work</dt>
                        <dd class="mt-2 text-lg text-ink-950">{{ $company['address'] }}</dd>
                    </div>
                    @if($hasEmail)
                    <div class="py-4">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-500">Email</dt>
                        <dd class="mt-2"><a href="mailto:{{ $company['email'] }}" class="break-all text-lg text-ink-950 hover:text-brand-500">{{ $company['email'] }}</a></dd>
                    </div>
                    @endif
                    <div class="py-4">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-500">On the call</dt>
                        <dd class="mt-2 text-base leading-relaxed text-ink-600">Location, vehicle type and tyre size if you have it. We confirm options and an arrival estimate before we travel.</dd>
                    </div>
                </dl>
            </div>
            <div class="lg:col-span-7">
                <x-quote-form id="quote" :compact="true" />
            </div>
        </div>
    </div>
</section>
@endsection
