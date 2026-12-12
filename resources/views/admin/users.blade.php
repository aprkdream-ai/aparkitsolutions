@extends('admin.layout')
@section('title', 'Admins')
@section('content')
<div class="head"><div><h1>Admins</h1><p class="lead">Everyone here can edit the whole website and read enquiries.</p></div></div>
<div class="edit">
    <ul class="card card--flush list">@foreach ($users as $u)<li><span class="avatar avatar--soft" aria-hidden="true">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span><div class="list-main"><strong>{{ $u->name }}</strong><p>{{ $u->email }}</p></div>
        @if ($u->is(auth()->user()))<span class="tag tag--won">You</span>@else<form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove {{ $u->email }}? They will lose access immediately.">@csrf @method('DELETE')<button class="ibtn bad" aria-label="Remove {{ $u->name }}"><x-aicon name="trash" /></button></form>@endif</li>@endforeach</ul>
    <form class="card" method="POST">@csrf<h2>Add an admin</h2>
        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="100"></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
        <div class="field"><label for="password">Password</label><div class="with-btn"><input id="password" name="password" type="password" required minlength="12" autocomplete="new-password"><button type="button" class="ibtn" data-reveal="password" aria-label="Show password" aria-pressed="false"><x-aicon name="eye" /></button></div><p class="hint">At least 12 characters. Share it privately.</p></div>
        <button class="btn btn--wide">Add admin</button></form>
</div>
@endsection
