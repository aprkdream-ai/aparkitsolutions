@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('services.services')" :title="txt('services.services-to-build-deploy-and-manage')"
    :lead="txt('services.custom-software-and-ai-servers-and')">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('project-brief') }}">{{ txt('services.get-a-quote') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="{{ route('portfolio.index') }}">{{ txt('services.see-our-work') }}</a>
    </div>
    <x-slot:aside>
        <div class="glass">
            <p class="glass-label">{{ $services->count() }} {{ txt('services.services-in') }} {{ $groups->count() }} {{ txt('services.areas') }}</p>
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
                    <p class="scope-label">{{ txt('services.also-covered') }}</p>
                    <ul class="chips">@foreach ($group['scope'] as $item)<li class="chip chip--mint">{{ $item }}</li>@endforeach</ul>
                @endif
            </div>
        @endforeach
    </div>
</section>

<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('services.how-we-work') }}</p>
            <h2>{{ txt('services.one-process-across-every-service') }}</h2>
            <p class="lead">{{ txt('services.discovery-planning-iterative-delivery-and-careful') }}</p>
        </div>
        @include('partials.process')
    </div>
</section>

<x-cta :title="txt('services.not-sure-which-service-you-need')" :text="txt('services.describe-the-problem-you-want-to')" />
@endsection
