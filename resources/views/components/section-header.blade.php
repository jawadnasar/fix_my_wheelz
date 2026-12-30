@props(['label' => null, 'title', 'subtitle' => null, 'centered' => false, 'onDark' => false])

<div @class(['mx-auto max-w-3xl text-center' => $centered])>
    @if($label)
    <p @class(['section-label', '!text-brand-400' => $onDark])>{{ $label }}</p>
    @endif
    <h2 @class(['section-title', '!text-white' => $onDark])>{{ $title }}</h2>
    @if($subtitle)
    <p @class(['section-subtitle', 'mx-auto' => $centered, '!text-white/70' => $onDark])>{{ $subtitle }}</p>
    @endif
</div>
