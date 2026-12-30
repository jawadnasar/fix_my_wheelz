<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="font-display text-5xl uppercase leading-none text-ink-950">Sign in</h1>
        <p class="mt-3 text-sm text-ink-600">Use your account email and password.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email"
                          class="input-field mt-1.5 block w-full"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autofocus
                          autocomplete="username"
                          placeholder="you@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password"
                          class="input-field mt-1.5 block w-full"
                          type="password"
                          name="password"
                          required
                          autocomplete="current-password"
                          placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input id="remember_me"
                       type="checkbox"
                       class="border-stone text-brand-500 shadow-sm focus:ring-brand-500"
                       name="remember">
                <span class="ms-2 text-sm text-ink-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-brand-500 transition hover:text-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full">
            {{ __('Sign in') }}
        </button>
    </form>
</x-guest-layout>
