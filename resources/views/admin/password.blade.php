@extends('admin.layout')
@section('title', 'Password')
@section('content')
<div class="head"><h1>Change password</h1></div>
<form class="card narrow" method="POST">
    @csrf @method('PUT')
    <div class="field"><label for="c">Current password</label><input id="c" name="current_password" type="password" required autocomplete="current-password"></div>
    <div class="field"><label for="n">New password (at least 12 characters)</label><input id="n" name="password" type="password" required minlength="12" autocomplete="new-password"></div>
    <div class="field"><label for="r">Repeat new password</label><input id="r" name="password_confirmation" type="password" required autocomplete="new-password"></div>
    <button class="btn">Change password</button>
</form>
@endsection
