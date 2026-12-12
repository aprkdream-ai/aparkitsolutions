@props(['industry', 'count' => 0])
<a class="industry-tile" href="{{ route('industries.show', $industry['slug']) }}">
    <span class="icon-tile"><x-icon :name="$industry['icon']" /></span>
    <span class="industry-tile-title">{{ $industry['title'] }}</span>
    <span class="industry-tile-meta"><span class="industry-tile-count">{{ $count }}</span> {{ txt('industries.delivered') }} <x-icon name="arrow-right" /></span>
</a>
