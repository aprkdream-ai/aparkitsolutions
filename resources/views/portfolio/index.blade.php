@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('portfolio.portfolio')" :title="txt('portfolio.our-work')"
    :lead="$projects->count().' projects across '.$industryCount.' industries, from trading platforms and AI-powered SaaS to CRM, ERP, e-commerce, and booking systems.'">
    <div class="btn-row"><a class="btn btn--primary" href="{{ route('project-brief') }}">{{ txt('portfolio.start-your-project') }} <x-icon name="arrow-right" class="icon-arrow" /></a></div>
    <x-slot:aside>@include('partials.hero-stats', ['label' => txt('portfolio.our-track-record'), 'chips' => $categories->values()->all()])</x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container">
        @if ($projects->isEmpty())
            <div class="empty-state">
                <span class="icon-tile"><x-icon name="folder" /></span>
                <h2>{{ txt('portfolio.case-studies-are-on-the-way') }}</h2>
                <p>{{ txt('portfolio.we-are-preparing-detailed-case-studies') }}</p>
                <a class="btn btn--primary" href="{{ route('project-brief') }}">{{ txt('portfolio.request-examples') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
            </div>
        @else
            @if ($projects->contains('draft', true))
                <p class="notice notice--draft"><x-icon name="alert" /> Draft sample entries are visible because CONTENT_SHOW_DRAFTS is enabled. They are hidden in production.</p>
            @endif
            @if ($categories->count() > 1)
                <nav class="filter-bar" data-filter-bar aria-label="{{ txt('portfolio.filter-projects-by-category') }}">
                    <a class="chip {{ $active ? '' : 'is-active' }}" href="{{ route('portfolio.index') }}" data-filter="" @unless ($active) aria-current="true" @endunless>{{ txt('portfolio.all') }}</a>
                    @foreach ($categories as $slug => $label)
                        <a class="chip {{ $active === $slug ? 'is-active' : '' }}" href="{{ route('portfolio.index', ['category' => $slug]) }}" data-filter="{{ $slug }}" @if ($active === $slug) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
            @endif
            <h2 class="visually-hidden">{{ txt('portfolio.projects') }}</h2>
            <div class="grid grid-3">
                @foreach ($projects as $project)
                    <div data-category="{{ \Illuminate\Support\Str::slug($project['category']) }}" class="{{ $active && \Illuminate\Support\Str::slug($project['category']) !== $active ? 'is-hidden' : '' }}">
                        <x-project-card :project="$project" :eager="$loop->index < 3" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<x-cta :title="txt('portfolio.have-a-project-like-these-in')" />
@endsection
