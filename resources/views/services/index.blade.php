@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" eyebrow="Services" title="Services to build, deploy, and manage your software"
    lead="Custom software and AI, servers and deployment, and the maintenance that keeps both dependable. Start with one, or bring us the whole job.">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('project-brief') }}">Get a Quote <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="{{ route('portfolio.index') }}">See our work</a>
    </div>
    <x-slot:aside>
        <div class="glass">
            <p class="glass-label">{{ $services->count() }} services in {{ $groups->count() }} areas</p>
            <ul class="hero-links">
                @foreach ($groups as $g)
                    <li><a href="#{{ $g['slug'] }}"><x-icon :name="$g['items'][0]['icon']" />{{ $g['title'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container service-sections">
        @foreach ($groups as $group)
            <div id="{{ $group['slug'] }}">
                <div class="section-head">
                    <p class="eyebrow">{{ $group['stage'] }}</p>
                    <h2>{{ $group['title'] }}</h2>
                    <p class="lead">{{ $group['text'] }}</p>
                </div>
                <div class="grid grid-3">
                    @foreach ($group['items'] as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>
                @if ($group['scope'])
                    <p class="scope-label">Also covered</p>
                    <ul class="chips">@foreach ($group['scope'] as $item)<li class="chip chip--mint">{{ $item }}</li>@endforeach</ul>
                @endif
            </div>
        @endforeach
    </div>
</section>

<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">How we work</p>
            <h2>One process across every service</h2>
            <p class="lead">Discovery, planning, iterative delivery, and careful launch, so you always know what is happening and why.</p>
        </div>
        @include('partials.process')
    </div>
</section>

<x-cta title="Not sure which service you need?" text="Describe the problem you want to solve. We will recommend the most practical approach, even if it is simpler than you expected." />
@endsection
