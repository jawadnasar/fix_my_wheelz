@props([
    'id' => 'quote',
    'compact' => false,
])

@php
    $fieldClass = 'input-field mt-2';
@endphp

<section id="{{ $id }}" @class(['scroll-mt-28', $compact ? '' : 'section-padding bg-paper'])>
    <div @class([$compact ? '' : 'container-site'])>
        <div @class(['rounded-3xl border border-stone bg-white p-6 sm:p-8', 'w-full' => ! $compact])>
            <p class="section-label">Quote request</p>
            <h2 class="mt-3 font-display text-4xl font-semibold leading-tight tracking-tight text-ink-950 sm:text-5xl">
                Tell us where the vehicle is
            </h2>
            <p class="mt-4 max-w-xl text-sm leading-relaxed text-ink-600 sm:text-base">
                Share the location, vehicle and what you need. If the tyre has already failed, calling is faster.
            </p>

            @if(session('quote_success'))
            <div class="mt-6 border border-brand-200 bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800" role="status">
                {{ session('quote_success') }}
            </div>
            @endif

            @if(session('quote_error'))
            <div class="mt-6 border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                {{ session('quote_error') }}
            </div>
            @endif

            <form action="{{ route('contact.add') }}" method="POST" class="mt-8 space-y-5" novalidate>
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="{{ $id }}_name" class="block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700">Name <span class="text-brand-500">*</span></label>
                        <input type="text" name="name" id="{{ $id }}_name" value="{{ old('name') }}" required maxlength="255"
                               class="{{ $fieldClass }} @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                               placeholder="Your name" autocomplete="name">
                        @error('name')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="{{ $id }}_phone" class="block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700">Phone <span class="text-brand-500">*</span></label>
                        <input type="tel" name="phone" id="{{ $id }}_phone" value="{{ old('phone') }}" required maxlength="40"
                               class="{{ $fieldClass }} @error('phone') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                               placeholder="Best number to reach you" autocomplete="tel">
                        @error('phone')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="{{ $id }}_email" class="block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700">Email <span class="text-brand-500">*</span></label>
                        <input type="email" name="email" id="{{ $id }}_email" value="{{ old('email') }}" required maxlength="255"
                               class="{{ $fieldClass }} @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                               placeholder="you@example.com" autocomplete="email">
                        @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="{{ $id }}_title" class="block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700">Subject <span class="text-brand-500">*</span></label>
                        <input type="text" name="title" id="{{ $id }}_title" value="{{ old('title') }}" required maxlength="255"
                               class="{{ $fieldClass }} @error('title') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                               placeholder="Puncture, new tyre, locking nut">
                        @error('title')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="{{ $id }}_message" class="block text-xs font-semibold uppercase tracking-[0.16em] text-ink-700">Message <span class="text-brand-500">*</span></label>
                    <textarea name="message" id="{{ $id }}_message" rows="5" required maxlength="2000"
                              class="{{ $fieldClass }} @error('message') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"
                              placeholder="Location, vehicle, tyre size if you know it, and what you need.">{{ old('message') }}</textarea>
                    @error('message')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-4 border-t border-stone pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-relaxed text-ink-500">
                        We reply by phone or email. For urgent help, call
                        <a href="tel:+{{ config('company.phone_link') }}" class="font-semibold text-brand-500 hover:underline">{{ config('company.phone') }}</a>.
                    </p>
                    <button type="submit" class="btn-primary shrink-0">Send request</button>
                </div>
            </form>
        </div>
    </div>
</section>
