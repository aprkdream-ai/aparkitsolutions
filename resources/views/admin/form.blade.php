@extends('admin.layout')
@php($title = $entry->exists ? \App\Support\AdminSchema::title($entry) : 'New '.$schema['one'])
@php($fields = collect($schema['fields']))
@php($aside = $fields->filter(fn ($f) => in_array($f[0], ['bool', 'select', 'date', 'image'])))
@php($seo = $fields->filter(fn ($f, $n) => str_starts_with($n, 'meta_')))
@php($main = $fields->except($aside->keys())->except($seo->keys()))
@php($heavy = fn ($f) => in_array($f[0], ['rows', 'pairs', 'map', 'refs']))
@section('title', $title)
@section('content')
<a class="crumb" href="{{ route('admin.entries', $collection) }}"><x-aicon name="arrow-left" /> {{ $schema['label'] }}</a>
<div class="head"><h1>{{ $title }}</h1>
    @if ($entry->exists)<div class="actions">@if ($url && empty($entry->data['draft']))<a class="btn btn--quiet" href="{{ $url }}" target="_blank" rel="noopener"><x-aicon name="external" /> View page</a>@endif</div>@endif</div>
<form id="entry" method="POST" enctype="multipart/form-data" data-dirty action="{{ $entry->exists ? route('admin.entries.update', [$collection, $entry]) : route('admin.entries.store', $collection) }}">
    @csrf @if ($entry->exists) @method('PUT') @endif
    <div class="edit">
        <div>
            <section class="card">
                @foreach ($main->reject($heavy) as $name => $field) @include('admin.field', ['value' => data_get($entry->data, $name)]) @endforeach
            </section>
            @foreach ($main->filter($heavy) as $name => $field)
                <section class="card">@include('admin.field', ['value' => data_get($entry->data, $name)])</section>
            @endforeach
            @if ($seo->isNotEmpty())
            <section class="card"><h2>Search engines</h2>
                <div class="serp" data-serp aria-hidden="true"><span>{{ preg_replace('#^https?://#', '', $url ?? url('/')) }}</span><b data-serp-title></b><p data-serp-desc></p></div>
                @foreach ($seo as $name => $field) @include('admin.field', ['value' => data_get($entry->data, $name)]) @endforeach
            </section>
            @endif
        </div>
        <div>
            <section class="card"><h2>Publishing</h2>
                @foreach ($aside->reject(fn ($f) => $f[0] === 'image') as $name => $field) @include('admin.field', ['value' => data_get($entry->data, $name)]) @endforeach
                @if (! empty($schema['keyed']))
                    <div class="field"><label for="slug">Page address</label>
                        @if ($entry->exists)<p class="fixed" id="slug">{{ $entry->slug }}</p>
                        @else<input id="slug" name="slug" value="{{ old('slug') }}" maxlength="120" placeholder="Created from the title"><p class="hint">Cannot be changed later, so links and search results keep working.</p>@endif
                    </div>
                @endif
                <input type="hidden" name="position" value="{{ old('position', $entry->position) }}">
            </section>
            @foreach ($aside->filter(fn ($f) => $f[0] === 'image') as $name => $field)
                <section class="card">@include('admin.field', ['value' => data_get($entry->data, $name)])</section>
            @endforeach
        </div>
    </div>
    <div class="bar"><span data-unsaved hidden>Unsaved changes</span><a class="btn btn--quiet" href="{{ route('admin.entries', $collection) }}">Cancel</a><button class="btn">{{ $entry->exists ? 'Save changes' : 'Create '.$schema['one'] }}</button></div>
</form>
@endsection
