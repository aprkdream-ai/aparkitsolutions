@extends('admin.layout')
@section('title', $e->name)
@section('content')
@php($d = $e->data)
@php($wa = strlen($digits = preg_replace('/\D/', '', $d['phone'] ?? '')) >= 10 ? (strlen($digits) === 10 ? '91'.$digits : $digits) : null)
<a class="crumb" href="{{ route('admin.enquiries') }}"><x-aicon name="arrow-left" /> Enquiries</a>
<div class="head"><div><h1>{{ $e->name }}</h1><p class="lead">{{ \App\Models\Enquiry::FORMS[$e->form] ?? $e->form }}, {{ $e->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i A') }} IST</p></div>
    <div class="actions"><a class="btn" href="mailto:{{ $e->email }}?subject={{ rawurlencode('Your enquiry to '.config('site.name')) }}"><x-aicon name="mail" /> Reply</a>
        @if ($wa)<a class="btn btn--quiet" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"><x-aicon name="whatsapp" /> WhatsApp</a>@endif
        @if (! empty($d['phone']))<a class="btn btn--quiet" href="tel:{{ preg_replace('/[^0-9+]/', '', $d['phone']) }}"><x-aicon name="phone" /> Call</a>@endif</div></div>
<div class="edit">
    <div>
        <div class="card"><h2>Message</h2><p class="message">{{ $d['message'] ?? '' }}</p></div>
        @if (! empty($d['attachments']))<div class="card"><h2>Attachments</h2><ul class="files">@foreach ($d['attachments'] as $i => $a)<li><a href="{{ route('admin.enquiries.file', [$e, $i]) }}"><x-aicon name="download" /> {{ $a['name'] }}</a></li>@endforeach</ul><p class="hint">Sent by a visitor. Open files only if you expect them.</p></div>@endif
    </div>
    <div>
        <form class="card" method="POST" data-dirty>@csrf @method('PUT')
            <h2>Follow-up</h2>
            <div class="field"><label for="status">Status</label><select id="status" name="status">@foreach (\App\Models\Enquiry::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $e->status) === $k)>{{ $l }}</option>@endforeach</select></div>
            <div class="field"><label for="note">Private note</label><textarea id="note" name="note" rows="4" maxlength="5000">{{ old('note', $e->note) }}</textarea></div>
            <button class="btn btn--wide">Save</button>
        </form>
        <div class="card"><h2>Details</h2><dl class="facts">
            @foreach (['Email' => $e->email, 'Phone' => $d['phone'] ?? null, 'Company' => $d['company'] ?? null, 'Country' => $d['country'] ?? null, 'Website' => $d['existing_site'] ?? null, 'Service' => $d['service_title'] ?? null, 'Industry' => $d['industry_title'] ?? null, 'Budget' => $d['budget'] ?? null, 'Timeline' => $d['timeline'] ?? null, 'Urgency' => $d['urgency'] ?? null, 'Source' => $d['source'] ?? null] as $l => $v)
                @if ($v)<div><dt>{{ $l }}</dt><dd>{{ $v }}</dd></div>@endif
            @endforeach
        </dl></div>
        <form method="POST" data-confirm="Delete this enquiry and its attachments? This cannot be undone.">@csrf @method('DELETE')<button class="btn btn--danger btn--wide"><x-aicon name="trash" /> Delete enquiry</button></form>
    </div>
</div>
@endsection
