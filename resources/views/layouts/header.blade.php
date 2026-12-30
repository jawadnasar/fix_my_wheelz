@php
    $company = config('company');
    $currentRoute = request()->route()?->getName();

    $navLinkClass = fn (bool $active) => 'rounded-full px-3 py-2 text-sm font-semibold transition '
        . ($active ? 'bg-brand-500 text-white' : 'text-ink-700 hover:bg-white hover:text-brand-500');
@endphp

<div x-data="{ ...mobileNav(), ...scrollHeader() }">
    <div class="site-header">
    <div class="site-topbar bg-brand-500 text-white">
        <div class="container-site flex h-9 items-center justify-between gap-3 text-[11px] font-medium uppercase tracking-[0.16em]">
            <p class="min-w-0 truncate">{{ $company['availability'] }} · Mobile tyre fitting</p>
            <x-whatsapp-button class="btn-wa-top shrink-0" label="WhatsApp" />
        </div>
    </div>

    <header :class="scrolled ? 'shadow-soft' : ''" class="border-b border-stone bg-paper/95 backdrop-blur">
        <div class="container-site">
            <div class="relative flex h-[4.5rem] items-center gap-4 lg:h-20">
                <a href="{{ route('home') }}" class="relative z-10 flex min-w-0 items-center gap-3" aria-label="{{ $company['name'] }}">
                    <img src="{{ asset($company['logo']) }}"
                         alt="{{ $company['name'] }}"
                         class="h-12 w-auto max-w-[11.5rem] object-contain sm:h-14 sm:max-w-[16rem]"
                         width="220"
                         height="56"
                         fetchpriority="high"
                         decoding="async">
                </a>

                <nav class="absolute left-1/2 hidden -translate-x-1/2 items-center gap-1 lg:flex" aria-label="Main navigation">
                    <a href="{{ route('home') }}" class="{{ $navLinkClass($currentRoute === 'home') }}">Home</a>
                    <a href="{{ route('services') }}" class="{{ $navLinkClass(str_starts_with((string) $currentRoute, 'services')) }}">Services</a>
                    <a href="{{ route('about-us') }}" class="{{ $navLinkClass($currentRoute === 'about-us') }}">About</a>
                    <a href="{{ route('locations') }}" class="{{ $navLinkClass(str_starts_with((string) $currentRoute, 'locations')) }}">Locations</a>
                    <a href="{{ route('contact') }}" class="{{ $navLinkClass($currentRoute === 'contact') }}">Contact</a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="{{ $navLinkClass($currentRoute === 'profile.edit') }}">Account</a>
                    @endauth
                </nav>

                <div class="relative z-10 ml-auto flex items-center gap-2">
                    <a href="{{ route('quote') }}" class="btn-outline hidden px-4 py-2.5 text-xs lg:inline-flex">Quote</a>
                    <x-call-button class="btn-call-header hidden lg:inline-flex" label="Call now" />
                    <x-call-button class="btn-call-compact lg:hidden" label="Call now" :aria-label="'Call '.$company['phone']" />
                    <button type="button"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-brand-500 lg:hidden"
                            @click="toggle()"
                            :aria-expanded="open"
                            aria-controls="mobile-menu"
                            aria-label="Open menu">
                        <i x-show="!open" class="fa-solid fa-bars text-lg"></i>
                        <i x-show="open" class="fa-solid fa-xmark text-lg" style="display:none"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         id="mobile-menu"
         class="fixed inset-0 z-50 lg:hidden"
         style="display: none;">
        <div class="absolute inset-0 bg-brand-900/70" @click="close()"></div>
        <nav class="absolute inset-y-0 left-0 flex w-full max-w-sm flex-col bg-brand-500 p-6 text-white"
             x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             aria-label="Mobile navigation">
            <div class="flex items-center justify-between">
                <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" class="h-12 w-auto max-w-[12rem] object-contain" width="192" height="48">
                <button type="button" @click="close()" class="inline-flex h-11 w-11 items-center justify-center" aria-label="Close menu">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="mt-10 flex flex-col gap-1 text-xl font-semibold">
                <a href="{{ route('home') }}" @click="close()" class="border-b border-white/10 py-3">Home</a>
                <a href="{{ route('services') }}" @click="close()" class="border-b border-white/10 py-3">Services</a>
                <a href="{{ route('about-us') }}" @click="close()" class="border-b border-white/10 py-3">About</a>
                <a href="{{ route('locations') }}" @click="close()" class="border-b border-white/10 py-3">Locations</a>
                <a href="{{ route('team') }}" @click="close()" class="border-b border-white/10 py-3">The team</a>
                <a href="{{ route('contact') }}" @click="close()" class="border-b border-white/10 py-3">Contact</a>
                <a href="{{ route('quote') }}" @click="close()" class="border-b border-white/10 py-3">Request a quote</a>
                @auth
                    <a href="{{ route('profile.edit') }}" @click="close()" class="border-b border-white/10 py-3">Account</a>
                @endauth
            </div>
            <x-call-button class="mt-8" @click="close()" />
            <p class="mt-4 text-xs uppercase tracking-[0.18em] text-white/60">{{ $company['availability'] }}</p>
        </nav>
    </div>
    </div>

    <div class="header-spacer" aria-hidden="true"></div>

    <div x-show="!open" class="fab-stack">
        <x-whatsapp-button icon-only
                           class="btn-wa-fab shadow-soft"
                           :aria-label="'WhatsApp '.$company['phone']" />
        <x-call-button icon-only
                       class="btn-call-fab shadow-soft"
                       :aria-label="'Call '.$company['phone'].' now'" />
    </div>
</div>
