@props(['service', 'tag' => 'h3'])
<article class="card card--hover">
    <span class="icon-tile"><x-icon :name="$service['icon']" /></span>
    <{{ $tag }} class="card-title"><a href="{{ service_url($service) }}">{{ $service['title'] }}</a></{{ $tag }}>
    <p>{{ $service['summary'] }}</p>
    <span class="link-arrow" aria-hidden="true">{{ txt('services.learn-more') }} <x-icon name="arrow-right" /></span>
</article>
