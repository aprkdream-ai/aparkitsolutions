@extends('admin.layout')
@section('title', 'Enquiries')
@section('content')
@php($status = request('status'))
<div class="head"><h1>Enquiries</h1><a class="btn btn--quiet" href="{{ route('admin.enquiries.export', request()->only('status', 'q')) }}"><x-aicon name="download" /> Export CSV</a></div>
<div class="tools">
    <nav class="tabs" aria-label="Filter by status">
        <a href="{{ route('admin.enquiries') }}" @if (! $status) aria-current="true" @endif>All <span>{{ $counts->sum() }}</span></a>
        @foreach (\App\Models\Enquiry::STATUSES as $k => $label)<a href="{{ route('admin.enquiries', ['status' => $k]) }}" @if ($status === $k) aria-current="true" @endif>{{ $label }} <span>{{ $counts[$k] ?? 0 }}</span></a>@endforeach
    </nav>
    <form class="search search--in"><x-aicon name="search" /><input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Name, email, or message" aria-label="Search enquiries">@if (is_string($status))<input type="hidden" name="status" value="{{ $status }}">@endif</form>
</div>
<div class="card card--flush">
    @forelse ($enquiries as $e) @include('admin.enquiry-row') @empty <p class="empty">{{ request()->hasAny(['q', 'status']) ? 'No enquiries match this filter.' : 'No enquiries yet. Messages from your website forms will appear here and still reach you by email.' }}</p> @endforelse
</div>
@if ($enquiries->hasPages())<nav class="pager" aria-label="Pages">@if ($enquiries->previousPageUrl())<a class="btn btn--quiet" href="{{ $enquiries->previousPageUrl() }}">Newer</a>@endif @if ($enquiries->nextPageUrl())<a class="btn btn--quiet" href="{{ $enquiries->nextPageUrl() }}">Older</a>@endif</nav>@endif
@endsection
