<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    @php
        $authTitles = [
            'login' => 'Sign in',
            'register' => 'Create an account',
            'password.request' => 'Reset password',
            'password.reset' => 'Choose a new password',
            'password.confirm' => 'Confirm password',
            'verification.notice' => 'Verify your email',
        ];
        $authTitle = $authTitles[request()->route()?->getName()] ?? 'Account';
        $photo = \App\Helpers\SiteImages::find('roadside');
    @endphp
    <title>{{ config('company.name') }} | {{ $authTitle }}</title>
    <link rel="icon" type="image/png" href="{{ asset(config('company.favicon')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper font-sans text-ink-950 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative hidden min-h-screen lg:block">
            <img src="{{ $photo['src'] }}" alt="" class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $photo['focus'] }}">
            <div class="absolute inset-0 bg-ink-950/70"></div>
            <div class="relative flex h-full flex-col justify-between p-10 text-white">
                <a href="{{ route('home') }}">
                    <img src="{{ asset(config('company.logo')) }}" alt="{{ config('company.name') }}" class="h-16 w-auto max-w-[18rem] object-contain" width="288" height="64">
                </a>
                <div>
                    <p class="max-w-sm font-display text-6xl uppercase leading-[0.9]">Mobile tyre fitting.</p>
                    <p class="mt-4 max-w-sm text-sm text-white/75">Account access for {{ config('company.name') }}.</p>
                </div>
            </div>
        </aside>
        <div class="flex flex-col justify-center px-6 py-12 sm:px-10">
            <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-3 lg:hidden">
                <img src="{{ asset(config('company.logo')) }}" alt="{{ config('company.name') }}" class="h-14 w-auto max-w-[16rem] object-contain" width="256" height="56">
            </a>
            <div class="mx-auto w-full max-w-md">
                {{ $slot }}
            </div>
            <p class="mx-auto mt-8 w-full max-w-md">
                <a href="{{ route('home') }}" class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-500 hover:text-brand-500">Back to the website</a>
            </p>
        </div>
    </div>
</body>
</html>
