@extends('layouts.app')

@php
    $company = config('company');
@endphp

@section('content')
<x-page-hero
    title="Customer feedback"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Customer feedback', 'url' => route('testimonials')],
    ]"
>
    Customer quotes appear here only when they come from a verified visit.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="max-w-2xl">
            <h2 class="section-title !mt-0">Genuine feedback only</h2>
            <p class="mt-6 text-lg leading-relaxed text-ink-700">
                There are no star ratings or testimonials on this page yet, because none have been supplied as genuine customer feedback for {{ $company['name'] }}. If you have used the service and want to tell us about the visit, call or send a message.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <x-call-button />
                <a href="{{ route('contact') }}" class="btn-outline">Send a message</a>
            </div>
        </div>
    </div>
</section>
@endsection
