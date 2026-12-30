@extends('layouts.app')

@section('content')
<x-page-hero :title="$project->name" :breadcrumb="[
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Projects', 'url' => route('portfolio')],
    ['label' => $project->name, 'url' => route('portfolio.show', $project)],
]">
    @if($project->category){{ $project->category->name }}@endif
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        <div class="grid gap-12 lg:grid-cols-2">
            <div class="border border-stone bg-white">
                @if($project->image)
                <img src="{{ asset('storage/images/projects/' . $project->image) }}"
                     alt="{{ $project->name }}"
                     class="w-full object-cover"
                     width="800"
                     height="500">
                @else
                <div class="flex aspect-video items-center justify-center text-sm text-ink-400">
                    No image has been added for this project.
                </div>
                @endif
            </div>
            <div>
                <h2 class="font-display text-4xl uppercase leading-none">Overview</h2>
                @if($project->description)
                <div class="mt-4 leading-relaxed text-ink-600">
                    {!! nl2br(e($project->description)) !!}
                </div>
                @else
                <p class="mt-4 text-ink-600">No description has been added for this project.</p>
                @endif

                <div class="mt-8 flex flex-wrap gap-4">
                    @if($project->link)
                    <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="btn-primary">
                        Open link
                    </a>
                    @endif
                    <a href="{{ route('contact') }}" class="btn-outline">Contact us</a>
                </div>
            </div>
        </div>

        @if($related->isNotEmpty())
        <div class="mt-20">
            <h2 class="font-display text-4xl uppercase leading-none">Related</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                @foreach($related as $item)
                <a href="{{ route('portfolio.show', $item) }}" class="block border border-stone bg-white p-5">
                    @if($item->image)
                    <img src="{{ asset('storage/images/projects/' . $item->image) }}"
                         alt="{{ $item->name }}"
                         class="mb-4 aspect-[16/10] w-full object-cover"
                         loading="lazy"
                         decoding="async"
                         width="300"
                         height="180">
                    @endif
                    <h3 class="font-display text-2xl uppercase leading-none text-ink-950">{{ $item->name }}</h3>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
