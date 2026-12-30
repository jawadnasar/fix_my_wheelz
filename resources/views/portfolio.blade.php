@extends('layouts.app')

@section('content')
<x-page-hero
    title="Projects"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Projects', 'url' => route('portfolio')],
    ]"
>
    Records published from the site. Each entry is stored content, shown as it was added.
</x-page-hero>

<section class="bg-paper">
    <div class="container-site section-padding">
        @if($categories->isNotEmpty())
        <div class="mb-10 flex flex-wrap gap-2" aria-label="Filter by category">
            <a href="{{ route('portfolio') }}" @class([
                'border px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em]',
                'border-ink-950 bg-ink-950 text-white' => empty($activeCategory),
                'border-stone bg-white text-ink-700 hover:border-ink-950' => ! empty($activeCategory),
            ])>All</a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category->id]) }}" @class([
                'border px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em]',
                'border-ink-950 bg-ink-950 text-white' => (string) $activeCategory === (string) $category->id,
                'border-stone bg-white text-ink-700 hover:border-ink-950' => (string) $activeCategory !== (string) $category->id,
            ])>{{ $category->name }}</a>
            @endforeach
        </div>
        @endif

        @if($projects->isEmpty())
        <p class="max-w-xl text-lg text-ink-600">No projects have been published yet.</p>
        @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
            <a href="{{ route('portfolio.show', $project) }}" class="group block border border-stone bg-white">
                @if($project->image)
                <img src="{{ asset('storage/images/projects/' . $project->image) }}"
                     alt="{{ $project->name }}"
                     class="aspect-[16/10] w-full object-cover"
                     loading="lazy"
                     decoding="async"
                     width="640"
                     height="400">
                @endif
                <div class="p-5">
                    @if($project->category)
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-500">{{ $project->category->name }}</p>
                    @endif
                    <h2 class="mt-2 font-display text-3xl uppercase leading-none text-ink-950 group-hover:text-brand-500">{{ $project->name }}</h2>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-10">
            {{ $projects->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
