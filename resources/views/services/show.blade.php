@extends('layouts.app')

@section('content')
@php($isServer = ($service['form'] ?? null) === 'server')
<x-page-hero :seo="$seo" :eyebrow="txt('services.service')" :title="$service['title']" :lead="$service['summary']">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ enquiry_url($service) }}">{{ $isServer ? txt('services.get-server-help') : txt('services.get-a-project-quote') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="#approach">{{ txt('services.our-approach') }}</a>
    </div>
    <x-slot:aside>
        <div class="glass">
            <div class="hero-feature">
                <span class="icon-tile icon-tile--glass"><x-icon :name="$service['icon']" /></span>
                <div><strong>{{ $service['title'] }}</strong><span>{{ count($service['deliverables']) }} {{ txt('services.deliverables') }} {{ count($service['approach']) }}{{ txt('services.step-approach') }}</span></div>
            </div>
            @if (! empty($service['tech']))
                <p class="glass-label">{{ txt('services.technologies') }}</p>
                <ul class="chips">@foreach ($service['tech'] as $t)<li class="chip">{{ $t }}</li>@endforeach</ul>
            @endif
        </div>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container detail">
        <div>
            <div class="detail-section prose">
                @foreach ($service['intro'] as $p)<p>{{ $p }}</p>@endforeach
            </div>

            @if (! empty($service['problems']))
                <div class="detail-section">
                    <h2>{{ txt('services.when-businesses-call-us') }}</h2>
                    <ul class="check-list">@foreach ($service['problems'] as $p)<li><x-icon name="alert" /><span>{{ $p }}</span></li>@endforeach</ul>
                </div>
            @endif

            @if (! empty($service['scope']))
                <div class="detail-section" id="scope">
                    <h2>{{ txt('services.what-we-can-do') }}</h2>
                    <div class="scope">
                        @foreach ($service['scope'] as $heading => $items)
                            <div><h3>{{ $heading }}</h3><ul>@foreach ($items as $item)<li>{{ $item }}</li>@endforeach</ul></div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (! empty($service['packages']))
                <div class="detail-section" id="plans">
                    <h2>{{ txt('services.maintenance-plans') }}</h2>
                    <div class="scope scope--plans">
                        @foreach ($service['packages'] as $plan)
                            <div><h3>{{ $plan['name'] }}</h3><p>{{ $plan['for'] }}</p><ul>@foreach ($plan['items'] as $item)<li>{{ $item }}</li>@endforeach</ul></div>
                        @endforeach
                    </div>
                    <p class="field-hint mt-lg">{{ $service['packages_note'] }}</p>
                </div>
            @endif

            <div class="detail-section">
                <h2>{{ empty($service['root']) ? txt('services.benefits') : txt('services.why-choose-apark') }}</h2>
                <div class="grid grid-benefits">
                    @foreach ($service['benefits'] as $b)
                        <div class="benefit">
                            <span class="benefit-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $b['title'] }}</h3>
                            <p>{{ $b['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="detail-section">
                <h2>{{ empty($service['root']) ? txt('services.whats-included') : txt('services.what-you-receive') }}</h2>
                <ul class="check-list check-list--2">
                    @foreach ($service['deliverables'] as $d)<li><x-icon name="check-circle" /><span>{{ $d }}</span></li>@endforeach
                </ul>
            </div>

            @if (! empty($service['tech']))
                <div class="detail-section">
                    <h2>{{ txt('services.technologies-we-use') }}</h2>
                    <ul class="chips">@foreach ($service['tech'] as $t)<li class="chip chip--mint">{{ $t }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="detail-section" id="approach">
                <h2>{{ txt('services.our-approach') }}</h2>
                <ol class="process">
                    @foreach ($service['approach'] as $step)<li><h3>{{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></li>@endforeach
                </ol>
            </div>

            <div class="detail-section">
                <h2>{{ txt('services.frequently-asked-questions') }}</h2>
                <x-faq :items="$service['faqs']" />
            </div>
        </div>

        <aside>
            <div class="aside-card aside-card--teal">
                <h2>{{ $isServer ? txt('services.need-help-with-a-server') : str_replace(':service', $service['title'], txt('services.planning-your-project')) }}</h2>
                <p>{{ $isServer ? txt('services.describe-the-setup-and-the-problem') : txt('services.share-your-requirements-and-we-will') }}</p>
                <a class="btn btn--light btn--block" href="{{ enquiry_url($service) }}">{{ txt('services.get-in-touch') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
            </div>
            @if ($solutions->isNotEmpty())
                <div class="aside-card">
                    <h2>{{ txt('services.challenges-this-solves') }}</h2>
                    <ul class="aside-links">
                        @foreach ($solutions as $s)
                            <li><a href="{{ route('solutions') }}#{{ $s['slug'] }}">{{ $s['title'] }} <x-icon name="arrow-right" /></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($posts->isNotEmpty())
                <div class="aside-card">
                    <h2>{{ txt('services.related-articles') }}</h2>
                    <ul class="aside-links">
                        @foreach ($posts as $post)
                            <li><a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }} <x-icon name="arrow-right" /></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($related->isNotEmpty())
                <div class="aside-card">
                    <h2>{{ txt('services.related-services') }}</h2>
                    <ul class="aside-links">
                        @foreach ($related as $r)
                            <li><a href="{{ service_url($r) }}">{{ $r['title'] }} <x-icon name="arrow-right" /></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>

@if ($projects->isNotEmpty())
<section class="section section--off">
    <div class="container">
        <div class="section-head"><p class="eyebrow">{{ txt('services.related-work') }}</p><h2>{{ $service['work']['title'] ?? txt('services.projects-using-this-service') }}</h2></div>
        <div class="grid grid-3">
            @foreach ($projects as $project)<x-project-card :project="$project" />@endforeach
        </div>
    </div>
</section>
@endif

<x-cta :service="$service['slug']" :server="$isServer" />
@endsection
