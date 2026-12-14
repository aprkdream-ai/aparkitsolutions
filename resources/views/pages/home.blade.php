@extends('layouts.app')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="hero-kicker">{{ txt('home.custom-software-development-cloud-server-management') }}</p>
            <h1>{{ txt('home.build-deploy-manage-your-digital-infrastructure') }}</h1>
            <p class="lead">{{ txt('home.apark-it-solutions-helps-startups-and') }}</p>
            <div class="btn-row">
                <a class="btn btn--light" href="{{ route('project-brief') }}">{{ txt('home.discuss-your-project') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
                <a class="btn btn--ghost-light" href="{{ route('services.index') }}">{{ txt('home.explore-our-services') }}</a>
            </div>
        </div>
        <div class="hero-visual">@include('partials.hero-art')</div>
    </div>
</section>

{{-- Company overview: verified figures only, all derived from content files --}}
<section class="trust" aria-label="{{ txt('home.company-overview') }}">
    <div class="container trust-grid">
        <p class="trust-text">{{ txt('home.apark-it-solutions-is-a-software') }}</p>
        <dl class="trust-stats">
            <div><dt>{{ txt('home.projects-delivered') }}</dt><dd>{{ $projectCount }}</dd></div>
            <div><dt>{{ txt('home.industries-served') }}</dt><dd>{{ $industries->count() }}</dd></div>
            <div><dt>{{ txt('home.technologies-in-our-stack') }}</dt><dd>{{ collect($tech)->flatten()->count() }}</dd></div>
            <div><dt>{{ txt('home.founded') }}</dt><dd>2024</dd></div>
        </dl>
    </div>
</section>

{{-- Services by outcome: Build, Deploy, Manage --}}
<section class="section" id="services">
    <div class="container">
        <div class="section-head section-head--row">
            <div>
                <p class="eyebrow">{{ txt('home.what-we-do') }}</p>
                <h2>{{ txt('home.custom-software-development-deployment-server-management') }}</h2>
                <p class="lead">{{ txt('home.one-team-to-build-your-software') }}</p>
            </div>
            <a class="btn btn--outline" href="{{ route('services.index') }}">{{ txt('home.view-all-services') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <div class="outcomes">
            @foreach (['Build' => txt('home.software-saas-erp-crm-mobile-applications'), 'Deploy' => txt('home.vps-cloud-migration-and-devops'), 'Manage' => txt('home.maintenance-monitoring-and-technical-support')] as $stage => $text)
                <div class="outcome">
                    <p class="outcome-title">{{ ['Build' => txt('home.build'), 'Deploy' => txt('home.deploy'), 'Manage' => txt('home.manage')][$stage] }}</p>
                    <p class="outcome-text">{{ $text }}</p>
                    @foreach ($serviceGroups->where('stage', $stage) as $group)
                        <div class="service-group">
                            <p class="service-group-title">{{ $group['title'] }}</p>
                            <ul>
                                @foreach ($group['items'] as $service)
                                    <li><a href="{{ service_url($service) }}"><x-icon :name="$service['icon']" /><span>{{ $service['title'] }}</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Business challenges --}}
<section class="section section--off" id="challenges">
    <div class="container">
        <div class="section-head section-head--row">
            <div>
                <p class="eyebrow">{{ txt('home.business-challenges-we-solve') }}</p>
                <h2>{{ txt('home.start-with-the-problem-not-the') }}</h2>
                <p class="lead">{{ txt('home.most-software-projects-begin-with-something') }}</p>
            </div>
            <a class="btn btn--outline" href="{{ route('solutions') }}">{{ txt('home.see-how-we-solve-them') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <ul class="challenges">
            @foreach ($solutions as $s)
                <li class="challenge">
                    <span class="icon-tile icon-tile--sm"><x-icon :name="$s['icon']" /></span>
                    <div>
                        <p class="challenge-title"><a href="{{ route('solutions') }}#{{ $s['slug'] }}">{{ $s['title'] }}</a></p>
                        <p>{{ $s['problem'] }}</p>
                        <p class="challenge-links">{{ $s['services']->pluck('title')->implode(' · ') }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Server, cloud, and DevOps --}}
<section class="section">
    <div class="container split">
        <div>
            <p class="eyebrow">{{ txt('home.server-cloud-devops') }}</p>
            <h2>{{ txt('home.your-server-looked-after-by-people') }}</h2>
            <p class="lead">{{ txt('home.we-set-up-migrate-and-maintain') }}</p>
            <ul class="check-list mt-lg">
                <li><x-icon name="check-circle" /><span>{{ txt_html('home.set-up-nginx-or-apache-plesk') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('home.move-shared-hosting-to-vps-with') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('home.release-docker-pm2-and-github-based') }}</span></li>
                <li><x-icon name="check-circle" /><span>{{ txt_html('home.maintain-updates-backups-and-monitoring-on') }}</span></li>
            </ul>
            <div class="btn-row mt-lg">
                <a class="btn btn--primary" href="{{ service_link('server-management') }}">{{ txt('home.explore-server-management') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
                <a class="btn btn--outline" href="{{ route('server-enquiry') }}">{{ txt('home.get-server-help') }}</a>
            </div>
            <p class="field-hint mt-lg">{{ txt('home.hosting-charges-are-paid-directly-to') }}</p>
        </div>
        <div class="infra-visual">@include('partials.infra-art')</div>
    </div>
    <div class="container">
        <ul class="infra-links">
            @foreach ([
                ['vps-server-setup', 'cloud', 'vps'], ['server-management', 'shield', 'linux'], ['laravel-deployment', 'rocket', 'deploy'],
                ['server-migration', 'refresh', 'migration'], ['server-management', 'layers', 'nginx', '#scope'], ['server-maintenance', 'calendar', 'maintenance'],
            ] as $item)
                <li><x-icon :name="$item[1]" /><div><p class="infra-title"><a href="{{ service_link($item[0]).($item[3] ?? '') }}">{{ txt('home.infra-'.$item[2]) }}</a></p><p>{{ txt('home.infra-'.$item[2].'-text') }}</p></div></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- AI and automation --}}
<section class="section section--mint">
    <div class="container split split--top">
        <div>
            <p class="eyebrow">{{ txt('home.ai-automation') }}</p>
            <h2>{{ txt('home.ai-where-it-removes-real-work') }}</h2>
            <p class="lead">{{ txt('home.chatbots-document-processing-and-workflow-automation') }}</p>
            <a class="link-arrow" href="{{ service_link('ai-integration-automation') }}">{{ txt('home.explore-ai-and-automation') }} <x-icon name="arrow-right" /></a>
        </div>
        <ul class="check-list check-list--2">
            @foreach ([txt('home.chatbots-that-answer-from-your-own'), txt('home.ocr-and-data-extraction-from-documents'), txt('home.openai-and-openrouter-integrations'), txt('home.local-models-with-ollama-for-private'), txt('home.voice-assistant-integrations'), txt('home.approvals-and-follow-ups-with-n8n')] as $item)
                <li><x-icon name="check-circle" /><span>{{ $item }}</span></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Case studies --}}
@if ($spotlight->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head section-head--row">
            <div>
                <p class="eyebrow">{{ txt('home.featured-case-studies') }}</p>
                <h2>{{ txt('home.software-development-projects-we-have-delivered') }}</h2>
                <p class="lead">{{ txt('home.a-selection-from') }} {{ $projectCount }} {{ txt('home.delivered-projects-from-ai-powered-saas') }}</p>
            </div>
            <a class="btn btn--outline" href="{{ route('portfolio.index') }}">{{ txt('home.view-portfolio') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <div class="cases">
            @foreach ($spotlight as $project)
                <article class="case">
                    <div class="case-media">
                        @if ($project['image'])
                            @php($thumb = preg_replace('/\.webp$/', '-640.webp', $project['image']))
                            <img src="{{ asset($thumb) }}" srcset="{{ asset($thumb) }} 640w, {{ asset($project['image']) }} 1280w" sizes="(min-width: 992px) 620px, 100vw" alt="{{ $project['image_alt'] }}" width="640" height="400" loading="lazy" decoding="async">
                        @endif
                    </div>
                    <div class="case-body">
                        <span class="badge">{{ $project['category'] }}</span>
                        <h3><a href="{{ route('portfolio.show', $project['slug']) }}">{{ $project['title'] }}</a></h3>
                        <dl class="case-facts">
                            <div><dt>{{ txt('home.the-challenge') }}</dt><dd>{{ $project['challenge'] }}</dd></div>
                            <div><dt>{{ txt('home.our-solution') }}</dt><dd>{{ $project['solution'] }}</dd></div>
                        </dl>
                        <ul class="chips">@foreach (array_slice($project['tech'], 0, 5) as $t)<li class="chip">{{ $t }}</li>@endforeach</ul>
                        <a class="link-arrow" href="{{ route('portfolio.show', $project['slug']) }}">{{ txt('home.read-the') }} {{ $project['title'] }} {{ txt('home.case-study') }} <x-icon name="arrow-right" /></a>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($moreWork->isNotEmpty())
            <p class="more-work"><span>{{ txt('home.more-of-our-work') }}</span>
                @foreach ($moreWork as $p)<a href="{{ route('portfolio.show', $p['slug']) }}">{{ $p['title'] }}</a>@endforeach
            </p>
        @endif
    </div>
</section>
@endif

{{-- Industries --}}
@if ($industries->isNotEmpty())
<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('home.industry-solutions') }}</p>
            <h2>{{ txt('home.solutions-shaped-by-industry-context') }}</h2>
            <p class="lead">{{ txt('home.different-sectors-face-different-constraints-we') }}</p>
        </div>
        @php($perIndustry = \App\Support\Content::projects()->countBy('industry'))
        <div class="grid grid-industries">
            @foreach ($industries as $industry)
                <x-industry-tile :industry="$industry" :count="$perIndustry[$industry['slug']] ?? 0" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Development approach --}}
<section class="section">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('home.development-approach') }}</p>
            <h2>{{ txt('home.discovery-first-code-second') }}</h2>
            <p class="lead">{{ txt('home.software-fails-more-often-from-unclear') }}</p>
        </div>
        @include('partials.process')
    </div>
</section>

{{-- Technology --}}
<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('home.technology-capabilities') }}</p>
            <h2>{{ txt('home.modern-proven-technology-stack') }}</h2>
            <p class="lead">{{ txt('home.we-choose-tools-for-reliability-security') }}</p>
        </div>
        @include('partials.tech', ['tech' => $tech])
    </div>
</section>

{{-- Why APARK --}}
<section class="section section--navy">
    <div class="container split split--top">
        <div>
            <p class="eyebrow">{{ txt('home.why-apark') }}</p>
            <h2>{{ txt('home.a-software-partner-focused-on-business') }}</h2>
            <p class="lead">{{ txt('home.writing-code-is-only-part-of') }}</p>
            <a class="btn btn--light" href="{{ route('about') }}">{{ txt('home.about-our-team') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <ul class="why-list">
            @foreach ([
                [txt('home.business-first-development'), txt('home.every-recommendation-ties-back-to-your')],
                [txt('home.custom-built-solutions'), txt('home.software-shaped-around-your-workflows-and')],
                [txt('home.scalable-architecture'), txt('home.designed-so-new-users-features-and')],
                [txt('home.transparent-process'), txt('home.clear-scope-regular-demos-on-staging')],
                [txt('home.practical-ai-adoption'), txt('home.ai-where-it-adds-real-value')],
                [txt('home.development-and-servers-together'), txt('home.the-team-that-writes-the-software')],
                [txt('home.integration-with-existing-systems'), txt('home.we-extend-what-you-already-have')],
                [txt('home.long-term-technical-support'), txt('home.maintenance-monitoring-and-improvements-as-your')],
            ] as [$title, $text])
                <li><x-icon name="check-circle" /><div><p class="why-title">{{ $title }}</p><p>{{ $text }}</p></div></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Testimonials (genuine only) --}}
@if (! empty($testimonials))
<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('home.client-feedback') }}</p>
            <h2>{{ txt('home.what-our-clients-say') }}</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($testimonials as $t)
                <figure class="card quote">
                    <blockquote>“{{ $t['quote'] }}”</blockquote>
                    <figcaption><strong>{{ $t['name'] }}</strong>{{ collect([$t['role'] ?? null, $t['company'] ?? null])->filter()->implode(', ') }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Insights --}}
@if ($posts->isNotEmpty())
<section class="section {{ empty($testimonials) ? 'section--off' : '' }}">
    <div class="container">
        <div class="section-head section-head--row">
            <div>
                <p class="eyebrow">{{ txt('home.insights') }}</p>
                <h2>{{ txt('home.practical-guidance-from-our-team') }}</h2>
            </div>
            <a class="btn btn--outline" href="{{ route('blog.index') }}">{{ txt('home.all-articles') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        </div>
        <div class="grid grid-3">
            @foreach ($posts as $post)
                <x-post-card :post="$post" tag="p" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Country pages --}}
@if ($markets->isNotEmpty())
<section class="markets" aria-label="{{ txt('home.markets-title') }}">
    <div class="container">
        <div><p class="markets-title">{{ txt('home.markets-title') }}</p><p>{{ txt('home.markets-text') }}</p></div>
        <ul class="chips">@foreach ($markets as $k => $m)<li><a class="chip" href="{{ route('market', $k) }}">{{ txt('home.markets-link') }} {{ $m['in'] }}</a></li>@endforeach</ul>
    </div>
</section>
@endif

{{-- FAQ --}}
<section class="section">
    <div class="container split split--top">
        <div>
            <p class="eyebrow">{{ txt('home.faq') }}</p>
            <h2>{{ txt('home.frequently-asked-questions') }}</h2>
            <p class="lead">{{ txt('home.answers-to-common-questions-about-working') }}</p>
            <a class="link-arrow" href="{{ route('contact') }}">{{ txt('home.ask-us-directly') }} <x-icon name="arrow-right" /></a>
        </div>
        <x-faq :items="$faqs" />
    </div>
</section>

<x-cta />
@endsection
