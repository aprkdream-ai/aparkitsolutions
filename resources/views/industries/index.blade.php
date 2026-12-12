@extends('layouts.app')

@section('content')
@php($allProjects = \App\Support\Content::projects())
<x-page-hero :seo="$seo" :eyebrow="txt('industries.industries')" :title="txt('industries.industries-we-serve')"
    :lead="txt('industries.technology-works-best-when-it-fits')">
    <x-slot:aside>
        <nav class="glass" aria-label="{{ txt('industries.industries') }}">
            <p class="glass-label">{{ $industries->count() }} {{ txt('industries.industries-2') }}</p>
            <div class="icon-grid">
                @foreach ($industries->take(9) as $i)
                    <a href="{{ route('industries.show', $i['slug']) }}"><x-icon :name="$i['icon']" />{{ \Illuminate\Support\Str::before($i['title'], ' &') }}</a>
                @endforeach
            </div>
        </nav>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container">
        <h2 class="visually-hidden">{{ txt('industries.industries') }}</h2>
        <div class="grid grid-2">
            @foreach ($industries as $industry)
                @php($items = $allProjects->where('industry', $industry['slug']))
                <article class="card card--hover industry-card">
                    <div class="industry-card-head">
                        <span class="icon-tile icon-tile--solid"><x-icon :name="$industry['icon']" /></span>
                        <div>
                            <h3><a href="{{ route('industries.show', $industry['slug']) }}">{{ $industry['title'] }}</a></h3>
                            <span class="industry-card-count">{{ $items->count() }} {{ \Illuminate\Support\Str::plural('project', $items->count()) }} {{ txt('industries.delivered') }}</span>
                        </div>
                    </div>
                    <p>{{ $industry['summary'] }}</p>
                    @if ($items->isNotEmpty())
                        <ul class="chips">@foreach ($items->take(4) as $p)<li class="chip">{{ $p['title'] }}</li>@endforeach @if ($items->count() > 4)<li class="chip chip--mint">+{{ $items->count() - 4 }} {{ txt('industries.more') }}</li>@endif</ul>
                    @endif
                    <span class="link-arrow" aria-hidden="true">{{ txt('industries.explore-solutions') }} <x-icon name="arrow-right" /></span>
                </article>
            @endforeach
        </div>
    </div>
</section>

<x-cta />
@endsection
