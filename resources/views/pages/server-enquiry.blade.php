@extends('layouts.app')

@section('content')
@php($contact = config('site.contact'))
@php($select = fn (string $name, array $items) => collect($items)->map(fn ($i) => '<option value="'.e($i).'"'.(old($name) === $i ? ' selected' : '').'>'.e($i).'</option>')->implode(''))
<x-page-hero :seo="$seo" eyebrow="Server enquiry" title="Tell us about your server"
    lead="For VPS setup, migration, deployment, maintenance, or a server that is misbehaving. Share what you know and leave the rest blank." />

<section class="section">
    <div class="container split split--wide-left split--top">
        <div class="panel">
            <div data-form-status aria-live="polite">
                @if (session('contact_status') === 'error')
                    <div class="alert alert--error" role="alert"><x-icon name="alert" /><div><strong>Sorry, we could not send your enquiry.</strong> Please try again in a few minutes.</div></div>
                @elseif ($errors->any())
                    <div class="alert alert--error" role="alert"><x-icon name="alert" /><div><strong>Please check the highlighted fields.</strong></div></div>
                @endif
            </div>

            <form class="form" method="POST" action="{{ route('server-enquiry.store') }}" novalidate data-loading data-ajax data-form-name="server_enquiry">
                @include('partials.form-guard')
                <div class="form-row">
                    <x-field name="service" label="Service required" type="select" required>
                        <option value="">Select a service</option>
                        @foreach ($services as $s)<option value="{{ $s['slug'] }}" @selected(old('service', $selectedService) === $s['slug'])>{{ $s['title'] }}</option>@endforeach
                        <option value="other" @selected(old('service') === 'other')>Other / not sure</option>
                    </x-field>
                    <x-field name="urgency" label="Urgency" type="select" required><option value="">Select urgency</option>{!! $select('urgency', $options['urgency']) !!}</x-field>
                </div>
                <x-field name="problem" label="Current problem or goal" type="textarea" rows="5" required minlength="20" maxlength="3000"
                    hint="Please do not include passwords, private keys, or root credentials." />
                <div class="form-row">
                    <x-field name="provider" label="Server provider" type="select"><option value="">Select a provider</option>{!! $select('provider', $options['providers']) !!}</x-field>
                    <x-field name="environment" label="Current hosting" type="select"><option value="">Select hosting type</option>{!! $select('environment', $options['environments']) !!}</x-field>
                </div>
                <div class="form-row">
                    <x-field name="system" label="Operating system" type="select"><option value="">Select a system</option>{!! $select('system', $options['systems']) !!}</x-field>
                    <x-field name="technology" label="Application technology" maxlength="200" placeholder="Laravel, Node.js, WordPress…" />
                </div>
                <div class="form-row">
                    <x-field name="name" label="Full name" required autocomplete="name" maxlength="100" />
                    <x-field name="email" label="Business email" type="email" required autocomplete="email" maxlength="150" />
                </div>
                <div class="form-row">
                    <x-field name="phone" label="Phone / WhatsApp" type="tel" autocomplete="tel" maxlength="30" />
                    <x-field name="company" label="Company name" autocomplete="organization" maxlength="150" />
                </div>
                <x-field name="details" label="Additional information" type="textarea" rows="3" maxlength="3000" />
                @include('partials.form-verify')
                <button class="btn btn--primary" type="submit" data-loading-text="Sending…"><span data-label>Send server enquiry</span> <x-icon name="arrow-right" class="icon-arrow" /><span class="spinner" aria-hidden="true"></span></button>
            </form>
        </div>

        <div class="stack">
            <div class="aside-card aside-card--teal">
                <h2>What happens next?</h2>
                <ol class="check-list">
                    <li><x-icon name="check-circle" /><span>We read your notes and reply with any questions.</span></li>
                    <li><x-icon name="check-circle" /><span>We agree on a safe way to share access, if a review is needed.</span></li>
                    <li><x-icon name="check-circle" /><span>You receive a written scope and quote before work starts.</span></li>
                </ol>
            </div>
            <div class="aside-card">
                <h2>Good to know</h2>
                <p>VPS, cloud, and licence charges are paid directly to your provider and are separate from our work.</p>
                <ul class="aside-links">
                    <li><a href="{{ route('project-brief') }}">Planning software instead? <x-icon name="arrow-right" /></a></li>
                    @if ($contact['phone'])<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">Call {{ $contact['phone'] }} <x-icon name="phone" /></a></li>@endif
                    @if ($wa = whatsapp_url('Hello APARK IT Solutions, I need help with a server.'))<li><a href="{{ $wa }}" target="_blank" rel="noopener">Ask on WhatsApp <x-icon name="whatsapp" /></a></li>@endif
                    @if ($contact['meeting_url'])<li><a href="{{ $contact['meeting_url'] }}" target="_blank" rel="noopener" data-meeting>Book a call <x-icon name="calendar" /></a></li>@endif
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
