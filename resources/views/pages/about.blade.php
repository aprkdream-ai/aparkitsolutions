@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('about.about-us')" :title="txt('about.your-technology-partner-for-building-solving')"
    :lead="txt('about.apark-it-solutions-helps-businesses-turn')">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('project-brief') }}">{{ txt('about.work-with-us') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--outline" href="{{ route('portfolio.index') }}">{{ txt('about.view-our-work') }}</a>
    </div>
    <x-slot:aside>@include('partials.hero-stats', ['label' => config('site.slogans.0'), 'chips' => ['Laravel', 'Node.js', 'Python', 'React.js', 'React Native', 'Flutter', 'AWS']])</x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container split">
        <div class="prose">
            <p class="eyebrow">{{ txt('about.who-we-are') }}</p>
            <h2 class="mt-0">{{ txt('about.technology-with-a-clear-purpose') }}</h2>
            <p>{{ txt_html('about.founded-in-2024-we-are-a') }}</p>
            <p>{{ txt('about.sometimes-the-answer-is-a-new') }}</p>
            <p>{{ txt_html('about.our-name-reflects-how-we-work') }}</p>
        </div>
        <div class="grid">
            <div class="panel panel--teal">
                <span class="icon-tile icon-tile--glass"><x-icon name="target" /></span>
                <h3 class="mt-lg">{{ txt('about.our-mission') }}</h3>
                <p class="mb-0">{{ txt('about.to-help-businesses-of-every-size') }}</p>
            </div>
            <div class="panel">
                <span class="icon-tile"><x-icon name="compass" /></span>
                <h3 class="mt-lg">{{ txt('about.our-vision') }}</h3>
                <p class="mb-0 muted">{{ txt('about.to-be-the-technology-partner-businesses') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section section--off" id="founder">
    <div class="container split split--top">
        <div class="prose">
            <p class="eyebrow">{{ txt('about.founder') }}</p>
            <h2 class="mt-0">{{ txt('about.anil-prajapati-founder-solution-architect') }}</h2>
            <p>{{ txt('about.anil-has-more-than-11-years') }}</p>
            <p>{{ txt('about.that-experience-continues-past-the-code') }}</p>
            <p>{{ txt('about.as-founder-anil-leads-the-architecture') }}</p>
        </div>
        <div>
            <div class="founder-card">
                <img src="{{ asset('assets/img/team/anil-prajapati.webp') }}" alt="{{ txt('about.anil-photo-alt') }}" width="600" height="600" loading="lazy" decoding="async">
                <dl>
                    <div><dt>{{ txt('about.founder-years-text') }}</dt><dd>{{ txt('about.founder-years') }}</dd></div>
                    <div><dt>{{ txt('about.company-year-text') }}</dt><dd>{{ txt('about.company-year') }}</dd></div>
                </dl>
            </div>
            <dl class="facts">
                @foreach ([
                    ['about.full-stack-development', 'about.laravel-codeigniter-node-js-python-react'],
                    ['about.software-architecture', 'about.architecture-text'],
                    ['about.erp-crm-saas', 'about.erp-crm-saas-text'],
                    ['about.server-management', 'about.server-management-text'],
                    ['about.cloud-devops', 'about.cloud-devops-text'],
                    ['about.ai-and-integrations', 'about.llm-integrations-ocr-n8n-payment-gateways'],
                ] as [$area, $detail])
                    <div><dt>{{ txt($area) }}</dt><dd>{{ txt($detail) }}</dd></div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('about.our-values') }}</p>
            <h2>{{ txt('about.the-principles-behind-every-project') }}</h2>
        </div>
        <div class="grid grid-3">
            @foreach ([
                ['eye', txt('about.transparency'), txt('about.clear-estimates-honest-timelines-and-open')],
                ['shield', txt('about.quality-and-security'), txt('about.well-tested-secure-maintainable-code-we')],
                ['users', txt('about.partnership'), txt('about.we-work-as-an-extension-of')],
                ['bulb', txt('about.practical-innovation'), txt('about.we-use-new-technology-where-it')],
                ['target', txt('about.ownership'), txt('about.we-take-responsibility-for-outcomes-and')],
                ['refresh', txt('about.continuous-improvement'), txt('about.we-learn-from-every-project-and')],
            ] as [$icon, $title, $text])
                <div class="card">
                    <span class="icon-tile"><x-icon :name="$icon" /></span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--off">
    <div class="container split split--top">
        <div>
            <p class="eyebrow">{{ txt('about.our-approach') }}</p>
            <h2>{{ txt('about.how-we-deliver') }}</h2>
            <p class="lead">{{ txt('about.a-structured-collaborative-process-keeps-every') }}</p>
            <ul class="check-list mt-lg">
                <li><x-icon name="check-circle" /><span>{{ txt_html('about.discovery-first-we-understand-goals-users') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('about.phased-delivery-early-working-releases-reduce') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('about.single-point-of-contact-clear-communication') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('about.full-handover-source-code-documentation-and') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('about.long-term-support-maintenance-monitoring-and') }}</span></li>
            </ul>
        </div>
        <div>
            <p class="eyebrow">{{ txt('about.technical-expertise') }}</p>
            <h2>{{ txt('about.capabilities-across-the-stack') }}</h2>
            <p class="lead">{{ txt('about.as-a-team-we-cover-the') }}</p>
            <div class="icon-grid icon-grid--light mt-lg">
                @foreach (\App\Support\Content::services() as $s)
                    <a href="{{ service_url($s) }}"><x-icon :name="$s['icon']" />{{ \Illuminate\Support\Str::before($s['title'], ' &') }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if (! empty($team))
<section class="section">
    <div class="container">
        <div class="section-head center"><p class="eyebrow">{{ txt('about.our-team') }}</p><h2>{{ txt('about.the-people-behind-the-work') }}</h2></div>
        <div class="team-grid">
            @foreach ($team as $m)<x-team-card :member="$m" />@endforeach
        </div>
    </div>
</section>
@endif

<section class="section section--off">
    <div class="container">
        <div class="section-head center"><p class="eyebrow">{{ txt('about.technology') }}</p><h2>{{ txt('about.our-technology-stack') }}</h2><p class="lead">{{ txt('about.proven-tools-chosen-for-reliability-security') }}</p></div>
        @include('partials.tech', ['tech' => $tech])
    </div>
</section>

<x-cta :title="txt('about.lets-discuss-your-project')" :text="txt('about.tell-us-where-you-are-today')" />
@endsection
