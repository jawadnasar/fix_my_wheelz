<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-5xl uppercase leading-none text-ink-950">
            {{ __('Account') }}
        </h1>
    </x-slot>

    <div class="section-padding">
        <div class="container-site space-y-6">
            <div class="border border-stone bg-white p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="border border-stone bg-white p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="border border-stone bg-white p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
