@extends('layouts.app')

@php
    $tel = 'tel:+' . $company['phone_link'];
    $photo = \App\Helpers\SiteImages::find('wrench');
@endphp

@section('content')
<x-page-hero
    title="Request a quote"
    :image="$photo['src']"
    :image-alt="$photo['alt']"
    :image-focus="$photo['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Request a quote', 'url' => route('quote')],
    ]"
>
    Planned fittings and jobs that can wait. If you are already stuck, call {{ $company['phone'] }}.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid items-start gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <p class="section-label">Include</p>
                <ul class="mt-6 space-y-4 text-ink-700">
                    <li class="border-t border-stone pt-4">Where the vehicle is</li>
                    <li class="border-t border-stone pt-4">Car, van, EV or 4x4</li>
                    <li class="border-t border-stone pt-4">Tyre size, if you know it</li>
                    <li class="border-t border-ink-950 pt-4">Repair, replacement or another service</li>
                </ul>
                <x-call-button class="mt-8" />
                <p class="mt-3 text-xs uppercase tracking-[0.16em] text-ink-500">{{ $company['availability'] }}</p>
            </div>
            <div class="lg:col-span-8">
                <x-quote-form id="quote" :compact="true" />
            </div>
        </div>
    </div>
</section>
@endsection
