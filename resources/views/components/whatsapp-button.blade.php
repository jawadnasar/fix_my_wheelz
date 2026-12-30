@props([
    'label' => 'WhatsApp',
    'iconOnly' => false,
])

@php
    $company = config('company');
    $digits = preg_replace('/\D+/', '', (string) ($company['whatsapp'] ?? '')) ?? '';
    if ($digits === '') {
        $digits = preg_replace('/\D+/', '', (string) ($company['phone_link'] ?? '')) ?? '';
    }
    if (str_starts_with($digits, '0')) {
        $digits = '44'.substr($digits, 1);
    }

    $attrs = $attributes->class(['btn-wa']);
    if ($iconOnly && ! $attributes->has('aria-label')) {
        $attrs = $attrs->merge(['aria-label' => 'WhatsApp '.$company['phone']]);
    }
@endphp

<a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer" {{ $attrs }}>
    <span class="wa-icon" aria-hidden="true"><i class="fa-brands fa-whatsapp"></i></span>
    @unless($iconOnly)
        <span class="wa-label">{{ $label }}</span>
    @endunless
</a>
