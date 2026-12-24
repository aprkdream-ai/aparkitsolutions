<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in · APARK Admin</title>
    <link rel="icon" href="{{ asset_v('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/admin.min.css') }}">
    <script src="{{ asset_v('assets/js/admin.js') }}" defer></script>
</head>
<body class="auth">
<div class="auth-side">
    <div class="brand"><img src="{{ asset('assets/img/brand/apark-mark.png') }}" alt="" width="40" height="40"> <span>{{ config('site.name') }}</span></div>
    <p>Manage your website, portfolio, and enquiries in one place.</p>
</div>
<main class="auth-main">
    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf
        <h1>Sign in</h1>
        @error('email')<div class="alert" role="alert"><x-aicon name="alert" /><div>{{ $message }}</div></div>@enderror
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
        <div class="field"><label for="password">Password</label>
            <div class="with-btn"><input id="password" name="password" type="password" required autocomplete="current-password"><button type="button" class="ibtn" data-reveal="password" aria-label="Show password" aria-pressed="false"><x-aicon name="eye" /></button></div>
        </div>
        <button class="btn btn--wide">Sign in</button>
        <a class="back" href="{{ route('home') }}">Back to website</a>
    </form>
</main>
</body>
</html>
