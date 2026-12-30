@php
    $company = config('company');
    $services = collect(config('services_catalog'));
    $tel = 'tel:+' . $company['phone_link'];
    $social = array_filter($company['social'] ?? []);
@endphp

<footer class="bg-brand-900 text-white">
    <div class="h-1.5 bg-lime-500" aria-hidden="true"></div>
    <div class="container-site section-padding !pb-10">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3" aria-label="{{ $company['name'] }}">
                    <img src="{{ asset($company['logo']) }}"
                         alt="{{ $company['name'] }}"
                         class="h-16 w-auto max-w-[18rem] object-contain"
                         width="288"
                         height="64"
                         loading="lazy"
                         decoding="async">
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/70">
                    Mobile tyre fitting, puncture repair and roadside help. We come to the vehicle, day or night, at the roadside, at home or at work.
                </p>
                <x-call-button class="mt-6" />
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.22em] text-lime-500">Visit</h2>
                <ul class="mt-4 space-y-3 text-sm text-white/75">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('about-us') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('locations') }}" class="hover:text-white">Locations</a></li>
                    <li><a href="{{ route('team') }}" class="hover:text-white">The team</a></li>
                    <li><a href="{{ route('testimonials') }}" class="hover:text-white">Customer feedback</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-white">Recent projects</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white">Services</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('quote') }}" class="hover:text-white">Request a quote</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-[0.22em] text-lime-500">Services</h2>
                <ul class="mt-4 space-y-3 text-sm text-white/75">
                    @foreach($services as $service)
                    <li>
                        <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-white">{{ $service['title'] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-[0.22em] text-lime-500">Callout desk</h2>
                <ul class="mt-4 space-y-3 text-sm text-white/75">
                    <li>
                        <a href="{{ $tel }}" class="call-number flex-wrap font-display text-2xl font-semibold text-white sm:text-3xl">
                            <span class="call-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                            {{ $company['phone'] }}
                        </a>
                    </li>
                    <li>{{ $company['availability'] }}</li>
                    <li>{{ $company['address'] }}</li>
                    @if(!empty($company['email']))
                    <li><a href="mailto:{{ $company['email'] }}" class="break-all hover:text-white">{{ $company['email'] }}</a></li>
                    @endif
                </ul>
                @if($social)
                <ul class="mt-6 flex flex-wrap gap-3 text-xs uppercase tracking-[0.16em]">
                    @foreach($social as $platform => $url)
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-white/20 px-3 py-2 hover:border-white">
                            {{ ucfirst($platform) }}
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-6 pr-24 text-xs uppercase tracking-[0.14em] text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $company['name'] }}. All rights reserved.</p>
            <div class="flex flex-wrap gap-5">
                <a href="{{ route('privacy-policy') }}" class="hover:text-white">Privacy</a>
                <a href="{{ route('terms') }}" class="hover:text-white">Terms</a>
                <a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
