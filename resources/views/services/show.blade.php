@extends('layouts.app')

@php
    $tel = 'tel:+' . config('company.phone_link');
    $photo = \App\Helpers\SiteImages::forService($service['slug']);
@endphp

@section('content')
<x-page-hero
    :title="$service['title']"
    :image="$photo['src']"
    :image-alt="$photo['alt']"
    :image-focus="$photo['focus']"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Services', 'url' => route('services')],
        ['label' => $service['title'], 'url' => route('services.show', $service['slug'])],
    ]"
>
    {{ $service['short_description'] }}
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid gap-12 lg:grid-cols-12">
            <aside class="order-2 lg:col-span-4">
                <div class="rounded-3xl bg-brand-500 p-6 text-white lg:sticky lg:top-32">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-400">{{ $service['category'] }}</p>
                    <h2 class="mt-3 font-display text-4xl uppercase leading-none">Book this visit</h2>
                    <p class="mt-4 text-sm leading-relaxed text-white/70">Call for 24-hour attendance. Pricing is confirmed before we set off.</p>
                    <x-call-button class="mt-6 w-full" />
                    <a href="{{ route('quote') }}" class="btn-outline-light mt-3 w-full">Request a quote</a>
                    <a href="{{ route('services') }}" class="mt-4 inline-flex text-xs font-semibold uppercase tracking-[0.16em] text-white/70 hover:text-white">All services</a>
                </div>
            </aside>

            <div class="order-1 space-y-12 lg:col-span-8 lg:space-y-16">
                <div>
                    <h2 class="font-display text-4xl uppercase leading-none">What is included</h2>
                    <ul class="mt-6 divide-y divide-stone border-y border-stone">
                        @foreach($service['features'] as $feature)
                        <li class="py-4 text-base text-ink-800">{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-4xl uppercase leading-none">Why it helps</h2>
                    <ul class="mt-6 space-y-4">
                        @foreach($service['benefits'] as $benefit)
                        <li class="flex gap-3 text-ink-700">
                            <span class="mt-2 h-2 w-2 shrink-0 bg-brand-500" aria-hidden="true"></span>
                            <span>{{ $benefit }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-4xl uppercase leading-none">On the visit</h2>
                    <ol class="mt-6">
                        @foreach($service['process'] as $index => $step)
                        <li class="grid grid-cols-[auto_1fr] gap-5 border-t border-stone py-5">
                            <span class="font-display text-3xl text-brand-500">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="font-display text-2xl uppercase leading-none">{{ $step['step'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $step['description'] }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>

                @if(!empty($service['faq']))
                <div x-data="faq()">
                    <h2 class="font-display text-4xl uppercase leading-none">Questions</h2>
                    <div class="mt-6 border-t border-ink-950">
                        @foreach($service['faq'] as $index => $faq)
                        <div class="border-b border-stone">
                            <h3>
                                <button type="button" class="flex w-full items-center justify-between gap-4 py-4 text-left" @click="toggle({{ $index }})" :aria-expanded="active === {{ $index }}">
                                    <span class="font-display text-2xl uppercase leading-tight">{{ $faq['question'] }}</span>
                                    <span class="font-display text-2xl text-brand-500" aria-hidden="true" x-text="active === {{ $index }} ? '–' : '+'"></span>
                                </button>
                            </h3>
                            <div x-show="active === {{ $index }}" x-transition class="pb-4 text-sm leading-relaxed text-ink-600" style="display: none;">
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
