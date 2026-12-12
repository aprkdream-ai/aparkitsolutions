@extends('admin.layout')
@php($label = \App\Support\AdminSchema::pageLabel($page))
@section('title', $label.' texts')
@section('content')
<div class="head"><div><h1>{{ $label }}</h1><p class="lead">Change any wording on this page. Where a text contains **bold**, the stars make it bold.</p></div></div>
<div class="tools"><div class="search search--in"><x-aicon name="search" /><input type="search" placeholder="Find a text" aria-label="Find a text" data-texts-filter></div></div>
<form method="POST" data-dirty>
    @csrf @method('PUT')
    <div class="card texts">
        @foreach ($texts as $key => $default)
            @php($short = \Illuminate\Support\Str::after($key, '.'))
            @php($value = old('t.'.$short, txt($key)))
            <div class="field" data-text>
                <label for="t-{{ $short }}">{{ \Illuminate\Support\Str::limit(str_replace('**', '', $default), 70) }}</label>
                @if (mb_strlen($default) > 70)<textarea id="t-{{ $short }}" name="t[{{ $short }}]" data-grow rows="2" data-default="{{ $default }}">{{ $value }}</textarea>
                @else<input id="t-{{ $short }}" name="t[{{ $short }}]" value="{{ $value }}" data-default="{{ $default }}">@endif
                <button type="button" class="link" data-reset @if ($value === $default) hidden @endif>Restore original</button>
            </div>
        @endforeach
    </div>
    <div class="bar"><span data-unsaved hidden>Unsaved changes</span><button class="btn">Save texts</button></div>
</form>
@endsection
