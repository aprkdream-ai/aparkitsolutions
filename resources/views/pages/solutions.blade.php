@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('solutions.solutions')" :title="txt('solutions.business-challenges-we-solve-with-software')"
    :lead="txt('solutions.most-projects-start-with-something-in')">
    <div class="btn-row">
        <a class="btn btn--light" href="{{ route('project-brief') }}">{{ txt('solutions.discuss-your-project') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        <a class="btn btn--ghost-light" href="{{ route('industries.index') }}">{{ txt('solutions.browse-by-industry') }}</a>
    </div>
</x-page-hero>

<section class="section">
    <div class="container solutions">
        {{-- Each destination is linked once, at its first mention, so anchor texts stay unique. --}}
        @php($linked = [])
        @foreach ($solutions as $s)
            <article class="solution" id="{{ $s['slug'] }}">
                <div class="solution-head">
                    <span class="icon-tile"><x-icon :name="$s['icon']" /></span>
                    <h2>{{ $s['title'] }}</h2>
                </div>
                <dl class="case-facts">
                    <div><dt>{{ txt('solutions.the-problem') }}</dt><dd>{{ $s['problem'] }}</dd></div>
                    <div><dt>{{ txt('solutions.how-we-approach-it') }}</dt><dd>{{ $s['approach'] }}</dd></div>
                </dl>
                <div class="solution-links">
                    <p class="glass-label">{{ txt('solutions.relevant-services') }}</p>
                    <ul class="aside-links">
                        @foreach ($s['services'] as $service)
                            @if (in_array('s:'.$service['slug'], $linked))
                                <li><span>{{ $service['title'] }}</span></li>
                            @else
                                @php($linked[] = 's:'.$service['slug'])
                                <li><a href="{{ service_url($service) }}">{{ $service['title'] }} <x-icon name="arrow-right" /></a></li>
                            @endif
                        @endforeach
                    </ul>
                    @if ($s['projects']->isNotEmpty())
                        <p class="glass-label">{{ txt('solutions.related-work') }}</p>
                        <ul class="aside-links">
                            @foreach ($s['projects'] as $project)
                                @if (in_array('p:'.$project['slug'], $linked))
                                    <li><span>{{ $project['title'] }}</span></li>
                                @else
                                    @php($linked[] = 'p:'.$project['slug'])
                                    <li><a href="{{ route('portfolio.show', $project['slug']) }}">{{ $project['title'] }} <x-icon name="arrow-right" /></a></li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="section section--off">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">{{ txt('solutions.development-approach') }}</p>
            <h2>{{ txt('solutions.how-we-turn-a-problem-into') }}</h2>
        </div>
        @include('partials.process')
    </div>
</section>

<x-cta :title="txt('solutions.facing-a-different-challenge')" :text="txt('solutions.describe-what-is-not-working-we')" />
@endsection
