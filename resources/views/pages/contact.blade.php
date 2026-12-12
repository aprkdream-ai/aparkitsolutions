@extends('layouts.app')

@section('content')
@php($contact = config('site.contact'))
@php($chosen = old('service', $selectedService))
<x-page-hero :seo="$seo" :eyebrow="txt('contact.contact')" :title="txt('contact.lets-talk-about-your-project')"
    :lead="txt('contact.share-a-few-details-about-what')">
    @if ($contact['email'] || $contact['phone'] || whatsapp_url())
        <x-slot:aside>
            <div class="glass">
                <p class="glass-label">{{ txt('contact.prefer-to-reach-us-directly') }}</p>
                <ul class="hero-links">
                    @if ($contact['email'])<li><a href="mailto:{{ email_obfuscate($contact['email']) }}"><x-icon name="mail" /><span><small>{{ txt('contact.email') }}</small>{{ email_obfuscate($contact['email']) }}</span></a></li>@endif
                    @if ($contact['phone'])<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}"><x-icon name="phone" /><span><small>{{ txt('contact.call') }}</small>{{ $contact['phone'] }}</span></a></li>@endif
                    @if ($wa = whatsapp_url(txt('contact.hello-apark-it-solutions-i-would')))<li><a href="{{ $wa }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /><span><small>{{ txt('contact.whatsapp') }}</small>{{ txt('contact.chat-with-us') }}</span></a></li>@endif
                </ul>
            </div>
        </x-slot:aside>
    @endif
</x-page-hero>

<section class="section">
    <div class="container split split--wide-left split--top">
        <div class="panel">
<div data-form-status aria-live="polite">
            @if (session('contact_status') === 'sent')
                <div class="alert alert--success" role="status">
                    <x-icon name="check-circle" />
                    <div><strong>{{ txt('contact.thank-you-your-message-has-been') }}</strong>{{ txt('contact.we-have-received-your-enquiry-and') }}</div>
                </div>
            @elseif (session('contact_status') === 'error')
                <div class="alert alert--error" role="alert">
                    <x-icon name="alert" />
                    <div><strong>{{ txt('contact.sorry-we-could-not-send-your') }}</strong>{{ txt('contact.please-try-again-in-a-few') }}
                        @if ($contact['email']) {{ txt('contact.or-email-us-at') }} <a href="mailto:{{ email_obfuscate($contact['email']) }}">{{ email_obfuscate($contact['email']) }}</a>@endif.</div>
                </div>
            @elseif ($errors->any())
                <div class="alert alert--error" role="alert">
                    <x-icon name="alert" />
                    <div><strong>{{ txt('contact.please-check-the-highlighted-fields') }}</strong>{{ $errors->count() === 1 ? txt('contact.one-field-needs') : $errors->count().' fields need' }} {{ txt('contact.your-attention') }}</div>
                </div>
            @endif
            </div>

            <h2 class="h3">{{ txt('contact.send-us-a-message') }}</h2>
            <p class="muted small">{{ txt('contact.fields-marked') }} <span class="req">*</span> {{ txt('contact.are-required') }}</p>

            <form class="form" method="POST" action="{{ route('contact.store') }}" novalidate data-loading data-ajax>
                @include('partials.form-guard')

                <div class="form-row">
                    <x-field name="name" :label="txt('contact.full-name')" required autocomplete="name" maxlength="100" />
                    <x-field name="email" :label="txt('contact.email-address')" type="email" required autocomplete="email" maxlength="150" />
                </div>
                <div class="form-row">
                    <x-field name="phone" :label="txt('contact.phone')" type="tel" autocomplete="tel" maxlength="30" />
                    <x-field name="company" :label="txt('contact.company')" autocomplete="organization" maxlength="150" />
                </div>
                <div class="form-row">
                    <x-field name="service" :label="txt('contact.service-of-interest')" type="select">
                        <option value="">{{ txt('contact.select-a-service') }}</option>
                        @foreach ($services as $s)
                            <option value="{{ $s['slug'] }}" @selected($chosen === $s['slug'])>{{ $s['title'] }}</option>
                        @endforeach
                        <option value="other" @selected($chosen === 'other')>{{ txt('contact.other-not-sure') }}</option>
                    </x-field>
                    <x-field name="budget" :label="txt('contact.estimated-budget')" type="select">
                        <option value="">{{ txt('contact.select-a-range') }}</option>
                        @foreach ($contact['budgets'] as $b)
                            <option value="{{ $b }}" @selected(old('budget') === $b)>{{ $b }}</option>
                        @endforeach
                    </x-field>
                </div>
                <x-field name="message" :label="txt('contact.project-details')" type="textarea" required maxlength="5000"
                    :hint="txt('contact.what-are-you-looking-to-build')"
                    :placeholder="txt('contact.tell-us-about-your-project')" />

                @include('partials.form-verify')

                <div>
                    <button class="btn btn--primary" type="submit" data-loading-text="{{ txt('contact.sending') }}">
                        <span data-label>{{ txt('contact.send-message') }}</span> <x-icon name="arrow-right" class="icon-arrow" /><span class="spinner" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>

        <div class="stack">
            <div class="aside-card aside-card--teal">
                <h2>{{ txt('contact.what-happens-next') }}</h2>
                <ol class="check-list">
                    <li><x-icon name="check-circle" /><span>{{ txt('contact.we-review-your-requirements') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('contact.we-reply-to-clarify-details-or') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('contact.you-receive-a-recommended-approach-and') }}</span></li>
                </ol>
            </div>
            <div class="aside-card">
                <h2>{{ txt('contact.planning-a-larger-project') }}</h2>
                <p>{{ txt('contact.our-three-step-project-brief-helps') }}</p>
                <a class="link-arrow" href="{{ route('project-brief') }}">{{ txt('contact.fill-in-a-project-brief') }} <x-icon name="arrow-right" /></a>
            </div>
            @if ($contact['email'] || $contact['phone'] || $contact['address'] || $contact['hours'] || whatsapp_url())
                <div class="aside-card">
                    <h2>{{ txt('contact.contact-details') }}</h2>
                    <ul class="contact-list">
                        @if ($contact['email'])
                            <li><span class="icon-tile"><x-icon name="mail" /></span><div><span class="label">{{ txt('contact.email') }}</span><a href="mailto:{{ email_obfuscate($contact['email']) }}">{{ email_obfuscate($contact['email']) }}</a></div></li>
                        @endif
                        @if ($contact['phone'])
                            <li><span class="icon-tile"><x-icon name="phone" /></span><div><span class="label">{{ txt('contact.phone') }}</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></div></li>
                        @endif
                        @if ($wa = whatsapp_url())
                            <li><span class="icon-tile"><x-icon name="whatsapp" /></span><div><span class="label">{{ txt('contact.whatsapp') }}</span><a href="{{ $wa }}" target="_blank" rel="noopener">{{ txt('contact.chat-with-us') }}</a></div></li>
                        @endif
                        @if ($contact['address'])
                            <li><span class="icon-tile"><x-icon name="map-pin" /></span><div><span class="label">{{ txt('contact.address') }}</span>@include('partials.postal-address')</div></li>
                        @endif
                        @if ($contact['hours'])
                            <li><span class="icon-tile"><x-icon name="clock" /></span><div><span class="label">{{ txt('contact.hours') }}</span>{{ $contact['hours'] }}</div></li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>
    </div>

    @if ($contact['address'] && $contact['map_embed'])
        <div class="container">
            <div class="map-card">
                <div class="map-card-info">
                    <span class="icon-tile icon-tile--solid"><x-icon name="map-pin" /></span>
                    <div>
                        <h2>{{ txt('contact.visit-our-office') }}</h2>
                        @include('partials.postal-address')
                    </div>
                    <a class="btn btn--outline btn--sm" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode(config('site.name').', '.$contact['address']) }}" target="_blank" rel="noopener">{{ txt('contact.get-directions') }} <x-icon name="external" /></a>
                </div>
                <iframe class="map-embed" src="{{ $contact['map_embed'] }}" title="Map showing the location of {{ config('site.name') }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    @endif
</section>
@endsection
