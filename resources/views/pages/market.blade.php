@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('countries.software-development').' '.$market['in']" :title="$market['h1']" :lead="$market['lead']">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('project-brief') }}">{{ txt('countries.discuss-your-project') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="#work">{{ txt('countries.see-relevant-work') }}</a>
    </div>
    <x-slot:aside>
        <div class="glass">
            <p class="glass-label">{{ txt('countries.working-hours') }}</p>
            <div class="hero-feature"><span class="icon-tile icon-tile--glass"><x-icon name="clock" /></span><div><strong>{{ $market['hours'][0] }}</strong></div></div>
            <p class="mb-0">{{ $market['hours'][1] }}</p>
        </div>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container detail">
        <div>
            <div class="detail-section prose">@foreach ($market['intro'] as $p)<p>{{ $p }}</p>@endforeach</div>
            <div class="detail-section">
                <h2>{{ txt('countries.what-projects') }} {{ $market['in'] }} {{ txt('countries.usually-need') }}</h2>
                <div class="grid grid-benefits">
                    @foreach ($market['needs'] as [$title, $text])
                        <div class="benefit"><span class="benefit-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @endforeach
                </div>
            </div>
            <div class="detail-section prose"><h2>{{ txt('countries.quotes-and-contracts') }}</h2><p>{{ $market['commercial'] }}</p></div>
            <div class="detail-section"><h2>{{ txt('countries.frequently-asked-questions') }}</h2><x-faq :items="$market['faqs']" /></div>
        </div>
        <aside>
            <div class="aside-card aside-card--teal">
                <h2>{{ txt('countries.have-a-project-in-mind') }}</h2>
                <p>{{ txt('countries.send-a-short-brief-we-will') }}</p>
                <a class="btn btn--light btn--block" href="{{ route('project-brief') }}">{{ txt('countries.start-your-brief') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
            </div>
            <div class="aside-card">
                <h2>{{ txt('countries.services-to-start-with') }}</h2>
                <ul class="aside-links">@foreach ($services as $s)<li><a href="{{ service_url($s) }}">{{ $s['title'] }} <x-icon name="arrow-right" /></a></li>@endforeach</ul>
            </div>
            <div class="aside-card">
                <h2>{{ txt('countries.other-regions') }}</h2>
                <ul class="aside-links">@foreach ($markets as $k => $m)@continue($k === $key)<li><a href="{{ route('market', $k) }}">{{ txt('countries.software-development') }} {{ $m['in'] }} <x-icon name="arrow-right" /></a></li>@endforeach</ul>
            </div>
        </aside>
    </div>
</section>

<section class="section section--off" id="work">
    <div class="container">
        <div class="section-head"><p class="eyebrow">{{ txt('countries.relevant-work') }}</p><h2>{{ txt('countries.projects-with-similar-requirements') }}</h2><p class="lead">{{ txt('countries.chosen-for-what-they-do-not') }}</p></div>
        <div class="grid grid-3">@foreach ($projects as $project)<x-project-card :project="$project" />@endforeach</div>
    </div>
</section>

<x-cta />
@endsection
