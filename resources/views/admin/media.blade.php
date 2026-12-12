@extends('admin.layout')
@section('title', 'Media')
@section('content')
<div class="head"><div><h1>Media</h1><p class="lead">Images uploaded with projects, articles, and team members. Unused ones can be deleted.</p></div></div>
@if ($files->isEmpty())
    <div class="card empty-big"><x-aicon name="image" /><h2>No uploads yet</h2><p>Upload an image while editing a project, article, or team member. The original website images are not listed here.</p></div>
@else
<div class="media">@foreach ($files as $f)
    <figure class="card card--flush"><a href="{{ asset($f['path']) }}" target="_blank" rel="noopener"><img src="{{ asset(str_replace('.webp', '-640.webp', $f['path'])) }}" alt="{{ $f['name'] }}" loading="lazy"></a>
        <figcaption><strong>{{ $f['name'] }}</strong><span>{{ $f['kb'] }} KB</span>
        @if ($f['used'])<a href="{{ $f['used']['url'] }}">Used in {{ $f['used']['title'] }}</a>
        @else<form method="POST" data-confirm="Delete this image? This cannot be undone.">@csrf @method('DELETE')<input type="hidden" name="name" value="{{ $f['name'] }}"><button class="link bad">Delete unused image</button></form>@endif</figcaption></figure>
@endforeach</div>
@endif
@endsection
