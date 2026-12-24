@php($S = \App\Support\AdminSchema::class)
@php($link = fn (string $url, string $label, string $icon, bool $on, int $n = 0) => view('admin.navlink', compact('url', 'label', 'icon', 'on', 'n')))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#081E3E">
    <title>@yield('title', 'Admin') · APARK Admin</title>
    <link rel="icon" href="{{ asset_v('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/admin.min.css') }}">
    <script src="{{ asset_v('assets/js/admin.js') }}" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<aside class="side" id="side" aria-label="Admin menu">
    <a class="brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/brand/apark-mark.png') }}" alt="" width="40" height="40"> <span>APARK Admin</span></a>
    <nav>
        {{ $link(route('admin.dashboard'), 'Dashboard', 'home', request()->routeIs('admin.dashboard')) }}
        {{ $link(route('admin.enquiries'), 'Enquiries', 'inbox', request()->routeIs('admin.enquiries*'), \App\Models\Enquiry::whereNull('read_at')->count()) }}
        {{ $link(route('admin.media'), 'Media', 'image', request()->routeIs('admin.media')) }}
        <p>Content</p>
        @foreach ($S::collections() as $key => $c)
            {{ $link(route('admin.entries', $key), $c['label'], $S::COLLECTION_ICONS[$key], request()->route('collection') === $key) }}
        @endforeach
        <details @if (request()->routeIs('admin.texts')) open @endif>
            <summary><x-aicon name="text" /> Page texts <x-aicon name="chevron-down" class="icon chev" /></summary>
            @foreach ($S::textPages() as $p)
                <a class="sub" href="{{ route('admin.texts', $p) }}" @if (request()->route('page') === $p) aria-current="page" @endif>{{ $S::pageLabel($p) }}</a>
            @endforeach
        </details>
        <p>Site</p>
        {{ $link(route('admin.settings'), 'Settings', 'settings', request()->routeIs('admin.settings')) }}
        {{ $link(route('admin.users'), 'Admins', 'users', request()->routeIs('admin.users')) }}
    </nav>
</aside>
<button class="shade" type="button" data-menu-close aria-label="Close menu" tabindex="-1"></button>
<div class="page">
    <header class="top">
        <button class="ibtn menu-btn" type="button" data-menu aria-controls="side" aria-expanded="false" aria-label="Open menu"><x-aicon name="menu" /></button>
        <form class="search" role="search" action="{{ route('admin.search') }}">
            <x-aicon name="search" /><input name="q" type="search" value="{{ request()->routeIs('admin.search') && is_string(request('q')) ? request('q') : '' }}" placeholder="Search all content" aria-label="Search all content">
        </form>
        <a class="btn btn--quiet view-site" href="{{ route('home') }}" target="_blank" rel="noopener"><x-aicon name="external" /><span>View website</span></a>
        <details class="user">
            <summary aria-label="Account menu"><span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></summary>
            <div class="pop">
                <p><strong>{{ auth()->user()->name }}</strong><br>{{ auth()->user()->email }}</p>
                <a href="{{ route('admin.password') }}"><x-aicon name="lock" /> Change password</a>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button><x-aicon name="logout" /> Sign out</button></form>
            </div>
        </details>
    </header>
    <main id="main">
        @if (session('saved'))<p class="toast" role="status" data-toast><x-aicon name="check-circle" /> {{ session('saved') }}</p>@endif
        @if ($errors->any())<div class="alert" role="alert"><x-aicon name="alert" /><div><strong>Not saved. Please check:</strong><ul>@foreach (collect($errors->all())->unique() as $m)<li>{{ $m }}</li>@endforeach</ul></div></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
