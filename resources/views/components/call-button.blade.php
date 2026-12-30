@props([
    'label' => null,
    'iconOnly' => false,
    'invert' => false,
])

@php
    $company = config('company');
    $text = $label ?? ('Call '.$company['phone']);
    $attrs = $attributes->class([
        'btn-call',
        'btn-call-invert' => $invert,
    ]);
    if ($iconOnly && ! $attributes->has('aria-label')) {
        $attrs = $attrs->merge(['aria-label' => 'Call '.$company['phone']]);
    }
@endphp

<a href="tel:+{{ $company['phone_link'] }}" {{ $attrs }}>
    <span class="call-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
    @unless($iconOnly)
        <span class="call-label">{{ $text }}</span>
    @endunless
</a>
