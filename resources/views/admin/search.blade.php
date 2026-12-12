@extends('admin.layout')
@section('title', 'Search')
@section('content')
<div class="head"><div><h1>Search</h1><p class="lead">{{ mb_strlen($q) < 2 ? 'Type at least two letters.' : $total.' '.\Illuminate\Support\Str::plural('result', $total).' for “'.$q.'”'.($total > 60 ? ', first 60 shown' : '') }}</p></div></div>
@if ($results->isNotEmpty())
<ul class="card card--flush list">@foreach ($results as $r)<li><div class="list-main"><a href="{{ $r['url'] }}">{{ $r['title'] }}</a><p>{{ \Illuminate\Support\Str::excerpt($r['text'], $q, ['radius' => 60]) ?? \Illuminate\Support\Str::limit($r['text'], 120) }}</p></div><span class="tag tag--closed">{{ $r['type'] }}</span></li>@endforeach</ul>
@endif
@endsection
