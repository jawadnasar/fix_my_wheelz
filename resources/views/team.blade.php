@extends('layouts.app')

@php
    $company = config('company');
    $tel = 'tel:+' . $company['phone_link'];
    $photo = \App\Helpers\SiteImages::find('alloy');
@endphp

@section('content')
<x-page-hero
    title="The team"
    :image="$photo['src']"
    :image-alt="$photo['alt']"
    :image-focus="$photo['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'The team', 'url' => route('team')],
    ]"
>
    The people who answer the phone are the people who bring the kit to the vehicle.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="section-title !mt-0">One mobile crew</h2>
                <div class="mt-6 max-w-2xl space-y-4 text-lg leading-relaxed text-ink-700">
                    <p>
                        Fix My Wheelz does not publish individual staff profiles. The visit is handled by the mobile fitting team: jacks matched to the vehicle, impact tools, and torque checks before you leave.
                    </p>
                    <p>
                        Tell us the make, the tyre size if you have it, and whether the car is an EV, a van or a 4x4. We arrive prepared for that job rather than sending you to find a workshop.
                    </p>
                </div>
            </div>
            <aside class="why-tile lg:col-span-5">
                <h2 class="font-display text-3xl uppercase leading-none">Speak to the desk</h2>
                <p class="mt-4 text-sm leading-relaxed text-ink-600">{{ $company['availability'] }}</p>
                <x-call-button class="mt-6" />
            </aside>
        </div>
    </div>
</section>
@endsection
