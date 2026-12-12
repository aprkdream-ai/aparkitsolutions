@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="head"><div><h1>Hello, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1><p class="lead">{{ $unread ? $unread.' unread '.\Illuminate\Support\Str::plural('enquiry', $unread).' waiting for you.' : 'No unread enquiries.' }}</p></div>
    <div class="actions"><a class="btn btn--quiet" href="{{ route('admin.entries.create', 'projects') }}"><x-aicon name="plus" /> Project</a><a class="btn" href="{{ route('admin.entries.create', 'posts') }}"><x-aicon name="plus" /> Article</a></div></div>
@if ($empty)<div class="alert"><x-aicon name="alert" /><div>The database is empty, so the website is using its built-in files. Run <code>php artisan content:import</code> before editing.</div></div>@endif

<dl class="stats">
    <div><dt>Enquiries this month</dt><dd>{{ $month }}</dd></div>
    <div><dt>Services</dt><dd>{{ $counts['services'] ?? 0 }}</dd></div>
    <div><dt>Projects</dt><dd>{{ $counts['projects'] ?? 0 }}</dd></div>
    <div><dt>Articles</dt><dd>{{ $counts['posts'] ?? 0 }}</dd></div>
</dl>

<div class="cols">
    <section class="card card--flush">
        <div class="card-head"><h2>Latest enquiries</h2><a href="{{ route('admin.enquiries') }}">Open inbox</a></div>
        @forelse ($enquiries as $e) @include('admin.enquiry-row') @empty <p class="empty">Enquiries from your website forms will appear here.</p> @endforelse
    </section>
    <div>
        <section class="card card--flush">
            <div class="card-head"><h2>Recently edited</h2></div>
            <ul class="plain">
                @forelse ($recent as $r)<li><a href="{{ route('admin.entries.edit', [$r->collection, $r]) }}">{{ \App\Support\AdminSchema::title($r) }}</a><span>{{ $r->updated_at->diffForHumans() }}</span></li>@empty<li class="empty">Your edits will be listed here.</li>@endforelse
            </ul>
        </section>
        @if ($drafts->isNotEmpty())
        <section class="card card--flush">
            <div class="card-head"><h2>Drafts</h2></div>
            <ul class="plain">@foreach ($drafts->take(6) as $r)<li><a href="{{ route('admin.entries.edit', [$r->collection, $r]) }}">{{ \App\Support\AdminSchema::title($r) }}</a><span>{{ \App\Support\AdminSchema::find($r->collection)['label'] }}</span></li>@endforeach</ul>
        </section>
        @endif
    </div>
</div>

<h2 class="block">Manage content</h2>
<div class="tiles">
    @foreach (\App\Support\AdminSchema::collections() as $key => $c)
        <a href="{{ route('admin.entries', $key) }}"><x-aicon :name="\App\Support\AdminSchema::COLLECTION_ICONS[$key]" /><span>{{ $c['label'] }}</span><b>{{ $counts[$key] ?? 0 }}</b></a>
    @endforeach
</div>
@endsection
