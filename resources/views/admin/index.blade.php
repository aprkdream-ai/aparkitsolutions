@extends('admin.layout')
@section('title', $schema['label'])
@section('content')
@php($S = \App\Support\AdminSchema::class)
@php($hasDraft = isset($schema['fields']['draft']))
@php($sortable = $collection !== 'posts' && $entries->count() > 1)
@php($imageKey = isset($schema['fields']['photo']) ? 'photo' : (isset($schema['fields']['image']) ? 'image' : null))
<div class="head"><div><h1>{{ $schema['label'] }}</h1>@isset($schema['hint'])<p class="lead">{{ $schema['hint'] }}</p>@endisset</div><a class="btn" href="{{ route('admin.entries.create', $collection) }}"><x-aicon name="plus" /> Add {{ $schema['one'] }}</a></div>
@if ($entries->isEmpty())
    <div class="card empty-big"><x-aicon :name="$S::COLLECTION_ICONS[$collection]" /><h2>No {{ mb_strtolower($schema['label']) }} yet</h2><p>This section stays hidden on the website until you add one.</p></div>
@else
<div class="tools">
    @if ($hasDraft)<div class="tabs" role="group" aria-label="Filter by status"><button type="button" data-state="" aria-pressed="true">All <span>{{ $entries->count() }}</span></button><button type="button" data-state="live" aria-pressed="false">Live <span>{{ $entries->filter(fn ($e) => empty($e->data['draft']))->count() }}</span></button><button type="button" data-state="draft" aria-pressed="false">Drafts <span>{{ $entries->filter(fn ($e) => ! empty($e->data['draft']))->count() }}</span></button></div>@endif
    <div class="search search--in"><x-aicon name="search" /><input type="search" placeholder="Filter {{ mb_strtolower($schema['label']) }}" aria-label="Filter {{ mb_strtolower($schema['label']) }}" data-filter></div>
</div>
<ul class="card card--flush list" data-list-entries @if ($sortable) data-sort="{{ route('admin.entries.reorder', $collection) }}" @endif>
    @foreach ($entries as $e)
        @php($d = $e->data)
        @php($title = $S::title($e))
        @php($draft = ! empty($d['draft']))
        @php($img = $imageKey ? ($d[$imageKey] ?? null) : null)
        <li data-id="{{ $e->id }}" data-status="{{ $draft ? 'draft' : 'live' }}">
            @if ($sortable)<button type="button" class="grip" data-grip aria-label="Move {{ $title }}. Use the up and down arrow keys."><x-aicon name="grip" /></button>@endif
            @if ($imageKey)<span class="pic @if ($imageKey === 'photo') pic--round @endif">@if ($img && is_file(public_path($img)))<img src="{{ asset(is_file(public_path($t = str_replace('.webp', '-640.webp', $img))) ? $t : $img) }}" alt="" loading="lazy">@else<x-aicon name="image" />@endif</span>
            @elseif (! empty($d['icon']))<span class="pic pic--icon"><x-icon :name="$d['icon']" /></span>@endif
            <div class="list-main"><a data-title href="{{ route('admin.entries.edit', [$collection, $e]) }}">{{ $title }}</a><p>{{ \Illuminate\Support\Str::limit($collection === 'posts' ? \Illuminate\Support\Carbon::parse($d['date'])->format('j M Y').' · '.$d['category'] : ($d['summary'] ?? $d['role'] ?? $d['text'] ?? $d['a'] ?? $d['problem'] ?? $d['lead'] ?? $d['quote'] ?? implode(', ', $d['items'] ?? [])), 110) }}</p></div>
            @if (($d['enabled'] ?? true) === false)<span class="tag tag--closed">Not offered</span>
            @elseif ($collection === 'posts' && ! $draft && $d['date'] > now()->toDateString())<span class="tag tag--contacted">Scheduled</span>
            @elseif ($hasDraft)<span class="tag {{ $draft ? 'tag--closed' : 'tag--won' }}">{{ $draft ? 'Draft' : 'Live' }}</span>@endif
            <details class="more"><summary class="ibtn" aria-label="Actions for {{ $title }}"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><g fill="currentColor"><circle cx="12" cy="5" r="1.75"/><circle cx="12" cy="12" r="1.75"/><circle cx="12" cy="19" r="1.75"/></g></svg></summary>
                <div class="pop">
                    <a href="{{ route('admin.entries.edit', [$collection, $e]) }}"><x-aicon name="edit" /> Edit</a>
                    @if ($hasDraft)<form method="POST" action="{{ route('admin.entries.toggle', [$collection, $e]) }}">@csrf<button><x-aicon name="eye" /> {{ $draft ? 'Publish' : 'Move to drafts' }}</button></form>@endif
                    <form method="POST" action="{{ route('admin.entries.duplicate', [$collection, $e]) }}">@csrf<button><x-aicon name="copy" /> Duplicate</button></form>
                    <form method="POST" action="{{ route('admin.entries.destroy', [$collection, $e]) }}" data-confirm="Delete “{{ $title }}”? This cannot be undone.">@csrf @method('DELETE')<button class="bad"><x-aicon name="trash" /> Delete</button></form>
                </div>
            </details>
        </li>
    @endforeach
</ul>
<p class="empty" data-none hidden>Nothing matches this filter.</p>
@if ($sortable)<p class="hint">Drag the handle to change the order on the website.</p>@endif
@endif
@endsection
