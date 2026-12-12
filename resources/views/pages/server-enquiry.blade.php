@extends('layouts.app')

@section('content')
@php($contact = config('site.contact'))
@php($select = fn (string $name, array $items) => collect($items)->map(fn ($i) => '<option value="'.e($i).'"'.(old($name) === $i ? ' selected' : '').'>'.e($i).'</option>')->implode(''))
<x-page-hero :seo="$seo" :eyebrow="txt('server-enquiry.server-enquiry')" :title="txt('server-enquiry.tell-us-about-your-server')"
    :lead="txt('server-enquiry.for-vps-setup-migration-deployment-maintenance')" />

<section class="section">
    <div class="container split split--wide-left split--top">
        <div class="panel">
            <div data-form-status aria-live="polite">
                @if (session('contact_status') === 'error')
                    <div class="alert alert--error" role="alert"><x-icon name="alert" /><div><strong>{{ txt('server-enquiry.sorry-we-could-not-send-your') }}</strong> {{ txt('server-enquiry.please-try-again-in-a-few') }}</div></div>
                @elseif ($errors->any())
                    <div class="alert alert--error" role="alert"><x-icon name="alert" /><div><strong>{{ txt('server-enquiry.please-check-the-highlighted-fields') }}</strong></div></div>
                @endif
            </div>

            <form class="form" method="POST" action="{{ route('server-enquiry.store') }}" novalidate data-loading data-ajax data-form-name="server_enquiry">
                @include('partials.form-guard')
                <div class="form-row">
                    <x-field name="service" :label="txt('server-enquiry.service-required')" type="select" required>
                        <option value="">{{ txt('server-enquiry.select-a-service') }}</option>
                        @foreach ($services as $s)<option value="{{ $s['slug'] }}" @selected(old('service', $selectedService) === $s['slug'])>{{ $s['title'] }}</option>@endforeach
                        <option value="other" @selected(old('service') === 'other')>{{ txt('server-enquiry.other-not-sure') }}</option>
                    </x-field>
                    <x-field name="urgency" :label="txt('server-enquiry.urgency')" type="select" required><option value="">{{ txt('server-enquiry.select-urgency') }}</option>{!! $select('urgency', $options['urgency']) !!}</x-field>
                </div>
                <x-field name="problem" :label="txt('server-enquiry.current-problem-or-goal')" type="textarea" rows="5" required minlength="20" maxlength="3000"
                    :hint="txt('server-enquiry.please-do-not-include-passwords-private')" />
                <div class="form-row">
                    <x-field name="provider" :label="txt('server-enquiry.server-provider')" type="select"><option value="">{{ txt('server-enquiry.select-a-provider') }}</option>{!! $select('provider', $options['providers']) !!}</x-field>
                    <x-field name="environment" :label="txt('server-enquiry.current-hosting')" type="select"><option value="">{{ txt('server-enquiry.select-hosting-type') }}</option>{!! $select('environment', $options['environments']) !!}</x-field>
                </div>
                <div class="form-row">
                    <x-field name="system" :label="txt('server-enquiry.operating-system')" type="select"><option value="">{{ txt('server-enquiry.select-a-system') }}</option>{!! $select('system', $options['systems']) !!}</x-field>
                    <x-field name="technology" :label="txt('server-enquiry.application-technology')" maxlength="200" :placeholder="txt('server-enquiry.laravel-node-js-wordpress')" />
                </div>
                <div class="form-row">
                    <x-field name="name" :label="txt('server-enquiry.full-name')" required autocomplete="name" maxlength="100" />
                    <x-field name="email" :label="txt('server-enquiry.business-email')" type="email" required autocomplete="email" maxlength="150" />
                </div>
                <div class="form-row">
                    <x-field name="phone" :label="txt('server-enquiry.phone-whatsapp')" type="tel" autocomplete="tel" maxlength="30" />
                    <x-field name="company" :label="txt('server-enquiry.company-name')" autocomplete="organization" maxlength="150" />
                </div>
                <x-field name="details" :label="txt('server-enquiry.additional-information')" type="textarea" rows="3" maxlength="3000" />
                @include('partials.form-verify')
                <button class="btn btn--primary" type="submit" data-loading-text="{{ txt('server-enquiry.sending') }}"><span data-label>{{ txt('server-enquiry.send-server-enquiry') }}</span> <x-icon name="arrow-right" class="icon-arrow" /><span class="spinner" aria-hidden="true"></span></button>
            </form>
        </div>

        <div class="stack">
            <div class="aside-card aside-card--teal">
                <h2>{{ txt('server-enquiry.what-happens-next') }}</h2>
                <ol class="check-list">
                    <li><x-icon name="check-circle" /><span>{{ txt('server-enquiry.we-read-your-notes-and-reply') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('server-enquiry.we-agree-on-a-safe-way') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('server-enquiry.you-receive-a-written-scope-and') }}</span></li>
                </ol>
            </div>
            <div class="aside-card">
                <h2>{{ txt('server-enquiry.good-to-know') }}</h2>
                <p>{{ txt('server-enquiry.vps-cloud-and-licence-charges-are') }}</p>
                <ul class="aside-links">
                    <li><a href="{{ route('project-brief') }}">{{ txt('server-enquiry.planning-software-instead') }} <x-icon name="arrow-right" /></a></li>
                    @if ($contact['phone'])<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ txt('server-enquiry.call') }} {{ $contact['phone'] }} <x-icon name="phone" /></a></li>@endif
                    @if ($wa = whatsapp_url(txt('server-enquiry.hello-apark-it-solutions-i-need')))<li><a href="{{ $wa }}" target="_blank" rel="noopener">{{ txt('server-enquiry.ask-on-whatsapp') }} <x-icon name="whatsapp" /></a></li>@endif
                    @if ($contact['meeting_url'])<li><a href="{{ $contact['meeting_url'] }}" target="_blank" rel="noopener" data-meeting>{{ txt('server-enquiry.book-a-call') }} <x-icon name="calendar" /></a></li>@endif
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
