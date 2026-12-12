@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="'Software development '.$market['in']" :title="$market['h1']" :lead="$market['lead']">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('project-brief') }}">Discuss Your Project <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="#work">See relevant work</a>
    </div>
    <x-slot:aside>
        <div class="glass">
            <p class="glass-label">Working hours</p>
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
                <h2>What projects {{ $market['in'] }} usually need</h2>
                <div class="grid grid-benefits">
                    @foreach ($market['needs'] as [$title, $text])
                        <div class="benefit"><span class="benefit-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @endforeach
                </div>
            </div>
            <div class="detail-section prose"><h2>Quotes and contracts</h2><p>{{ $market['commercial'] }}</p></div>
            <div class="detail-section"><h2>Frequently asked questions</h2><x-faq :items="$market['faqs']" /></div>
        </div>
        <aside>
            <div class="aside-card aside-card--teal">
                <h2>Have a project in mind?</h2>
                <p>Send a short brief. We will reply with questions and a practical first step.</p>
                <a class="btn btn--light btn--block" href="{{ route('project-brief') }}">Start your brief <x-icon name="arrow-right" class="icon-arrow" /></a>
            </div>
            <div class="aside-card">
                <h2>Services to start with</h2>
                <ul class="aside-links">@foreach ($services as $s)<li><a href="{{ service_url($s) }}">{{ $s['title'] }} <x-icon name="arrow-right" /></a></li>@endforeach</ul>
            </div>
            <div class="aside-card">
                <h2>Other regions</h2>
                <ul class="aside-links">@foreach ($markets as $k => $m)@continue($k === $key)<li><a href="{{ route('market', $k) }}">Software development {{ $m['in'] }} <x-icon name="arrow-right" /></a></li>@endforeach</ul>
            </div>
        </aside>
    </div>
</section>

<section class="section section--off" id="work">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Relevant work</p><h2>Projects with similar requirements</h2><p class="lead">Chosen for what they do, not for where the client is based.</p></div>
        <div class="grid grid-3">@foreach ($projects as $project)<x-project-card :project="$project" />@endforeach</div>
    </div>
</section>

<x-cta />
@endsection
