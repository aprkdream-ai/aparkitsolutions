@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('blog.insights')" :title="$activeCategory ? $categories[$activeCategory] : txt('blog.insights-articles')"
    :lead="txt('blog.practical-articles-on-software-development-web')" />

<section class="section">
    <div class="container">
        @if ($categories->count() > 1)
            <nav class="filter-bar" aria-label="{{ txt('blog.article-categories') }}">
                <a class="chip {{ $activeCategory ? '' : 'is-active' }}" href="{{ route('blog.index') }}" @unless ($activeCategory) aria-current="page" @endunless>{{ txt('blog.all') }}</a>
                @foreach ($categories as $slug => $label)
                    <a class="chip {{ $activeCategory === $slug ? 'is-active' : '' }}" href="{{ route('blog.category', $slug) }}" @if ($activeCategory === $slug) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        @if ($posts->isEmpty())
            <div class="empty-state">
                <span class="icon-tile"><x-icon name="bulb" /></span>
                <h2>{{ txt('blog.no-articles-yet') }}</h2>
                <p>{{ txt('blog.new-articles-are-on-the-way') }}</p>
            </div>
        @else
            <h2 class="visually-hidden">{{ txt('blog.articles') }}</h2>
            <div class="grid grid-3">
                @foreach ($posts as $post)<x-post-card :post="$post" />@endforeach
            </div>
            {{ $posts->links() }}
        @endif
    </div>
</section>

<x-cta />
@endsection
