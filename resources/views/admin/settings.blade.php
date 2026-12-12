@extends('admin.layout')
@section('title', 'Settings')
@section('content')
@php($info = [
    'Company' => ['building', 'Name and slogans used across the website.'],
    'Menu' => ['menu', 'Links in the header and footer, in this order.'],
    'Form options' => ['check-circle', 'Choices visitors see in the website forms.'],
    'Contact' => ['phone', 'Empty fields are hidden on the website.'],
    'Social profiles' => ['globe', 'Only profiles with a link are shown.'],
    'SEO and tracking' => ['trending', 'Home page search result and Google tags.'],
    'Legal pages' => ['shield', 'Privacy policy, terms, and cookie policy.'],
])
<div class="head"><h1>Settings</h1></div>
<form method="POST" class="settings" data-dirty data-tabs>
    @csrf @method('PUT')
    <nav class="subnav" aria-label="Settings sections">
        @foreach ($groups as $g => $fields)
            @php($bad = collect(array_keys($fields))->contains(fn ($n) => $errors->has('f.'.str_replace('.', '__', $n).'*') || $errors->has('f.'.str_replace('.', '__', $n))))
            <a href="#{{ \Illuminate\Support\Str::slug($g) }}" @if ($bad) data-bad @endif><x-aicon :name="$info[$g][0] ?? 'settings'" /> {{ $g }}@if ($bad)<span class="sr"> (needs attention)</span>@endif</a>
        @endforeach
    </nav>
    <div>
    @foreach ($groups as $group => $fields)
        <section class="card" id="{{ \Illuminate\Support\Str::slug($group) }}" data-tab>
            <header><h2>{{ $group }}</h2>@isset($info[$group])<p class="lead">{{ $info[$group][1] }}</p>@endisset</header>
            <div class="pairs">
            @foreach ($fields as $name => $field)
                @if ($name === 'contact.budgets')<h3>Contact and project forms</h3>@elseif ($name === 'contact.server.providers')<h3>Server enquiry form</h3>@endif
                @include('admin.field', ['value' => config('site.'.$name) ?? $builtIn[$name] ?? null])
            @endforeach
            </div>
        </section>
    @endforeach
    </div>
    <div class="bar"><span data-unsaved hidden>Unsaved changes</span><button class="btn">Save settings</button></div>
</form>
@endsection
