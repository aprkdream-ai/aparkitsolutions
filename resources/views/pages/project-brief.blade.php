@extends('layouts.app')

@push('head')
    <noscript><style>.brief-step + .brief-step { display: grid; } .brief-progress, [data-step-next], [data-step-back] { display: none; }</style></noscript>
@endpush

@section('content')
@php($contact = config('site.contact'))
@php($chosenType = old('project_type', $selectedType))
@php($chosenIndustry = old('industry', $selectedIndustry))
<x-page-hero :seo="$seo" :eyebrow="txt('project-brief.project-brief')" :title="txt('project-brief.discuss-your-project')"
    :lead="txt('project-brief.three-short-steps-tell-us-what')" />

<section class="section">
    <div class="container split split--wide-left split--top">
        <div class="panel">
            <div data-form-status aria-live="polite">
                @if (session('contact_status') === 'sent')
                    <div class="alert alert--success" role="status">
                        <x-icon name="check-circle" />
                        <div><strong>{{ txt('project-brief.thank-you-your-project-brief-has') }}</strong> {{ txt('project-brief.we-will-review-it-and-reply') }}</div>
                    </div>
                @elseif (session('contact_status') === 'error')
                    <div class="alert alert--error" role="alert">
                        <x-icon name="alert" />
                        <div><strong>{{ txt('project-brief.sorry-we-could-not-send-your') }}</strong> {{ txt('project-brief.please-try-again-in-a-few') }}</div>
                    </div>
                @elseif ($errors->any())
                    <div class="alert alert--error" role="alert">
                        <x-icon name="alert" />
                        <div><strong>{{ txt('project-brief.please-check-the-highlighted-fields') }}</strong> {{ $errors->count() === 1 ? txt('project-brief.one-field-needs') : $errors->count().' fields need' }} {{ txt('project-brief.your-attention') }}</div>
                    </div>
                @endif
            </div>

            <form class="form brief" method="POST" action="{{ route('project-brief.store') }}" enctype="multipart/form-data" novalidate data-loading data-ajax data-steps data-form-name="project_brief">
                @include('partials.form-guard')

                <ol class="brief-progress" aria-label="{{ txt('project-brief.progress') }}">
                    <li data-step-label>{{ txt('project-brief.your-project') }}</li>
                    <li data-step-label>{{ txt('project-brief.the-challenge') }}</li>
                    <li data-step-label>{{ txt('project-brief.your-details') }}</li>
                </ol>

                <fieldset class="brief-step" data-step>
                    <legend class="h3" tabindex="-1">{{ txt('project-brief.your-project') }}</legend>
                    <fieldset class="field">
                        <legend>{{ txt('project-brief.project-type') }} <span class="req" aria-hidden="true">*</span></legend>
                        <div class="options">
                            @foreach ($projectTypes as $value => $type)
                                <label class="option"><input type="radio" name="project_type" value="{{ $value }}" required data-msg="{{ txt('project-brief.please-choose-the-type-of-project') }}" @checked($chosenType === $value)><span>{{ $type['label'] }}</span></label>
                            @endforeach
                        </div>
                        @error('project_type')<span class="field-error" id="f-project_type-error">{{ $message }}</span>@enderror
                    </fieldset>
                    <x-field name="industry" :label="txt('project-brief.industry')" type="select">
                        <option value="">{{ txt('project-brief.select-an-industry') }}</option>
                        @foreach ($industries as $industry)
                            <option value="{{ $industry['slug'] }}" @selected($chosenIndustry === $industry['slug'])>{{ $industry['title'] }}</option>
                        @endforeach
                        <option value="other" @selected($chosenIndustry === 'other')>{{ txt('project-brief.other') }}</option>
                    </x-field>
                    <div class="brief-nav"><button class="btn btn--primary" type="button" data-step-next>{{ txt('project-brief.continue') }} <x-icon name="arrow-right" class="icon-arrow" /></button></div>
                </fieldset>

                <fieldset class="brief-step" data-step>
                    <legend class="h3" tabindex="-1">{{ txt('project-brief.the-challenge') }}</legend>
                    <x-field name="challenge" :label="txt('project-brief.current-business-challenge')" type="textarea" rows="4" required minlength="20" maxlength="3000"
                        :data-msg="txt('project-brief.please-describe-the-challenge-in-at')"
                        :hint="txt('project-brief.what-is-not-working-today-and')" />
                    <x-field name="solution" :label="txt('project-brief.required-solution')" type="textarea" rows="3" maxlength="3000"
                        :hint="txt('project-brief.what-do-you-think-you-need')" />
                    <x-field name="integrations" :label="txt('project-brief.expected-integrations')" maxlength="1000"
                        :hint="txt('project-brief.for-example-accounting-software-a-payment')" />
                    <div class="brief-nav">
                        <button class="btn btn--outline" type="button" data-step-back>{{ txt('project-brief.back') }}</button>
                        <button class="btn btn--primary" type="button" data-step-next>{{ txt('project-brief.continue') }} <x-icon name="arrow-right" class="icon-arrow" /></button>
                    </div>
                </fieldset>

                <fieldset class="brief-step" data-step>
                    <legend class="h3" tabindex="-1">{{ txt('project-brief.your-details') }}</legend>
                    <div class="form-row">
                        <x-field name="name" :label="txt('project-brief.name')" required autocomplete="name" maxlength="100" :data-msg="txt('project-brief.please-enter-your-name')" />
                        <x-field name="email" :label="txt('project-brief.business-email')" type="email" required autocomplete="email" maxlength="150" :data-msg="txt('project-brief.please-enter-a-valid-email-address')" />
                    </div>
                    <div class="form-row">
                        <x-field name="phone" :label="txt('project-brief.phone-whatsapp')" type="tel" autocomplete="tel" maxlength="30" />
                        <x-field name="company" :label="txt('project-brief.company-name')" autocomplete="organization" maxlength="150" />
                    </div>
                    <div class="form-row">
                        <x-field name="country" :label="txt('project-brief.country')" autocomplete="country-name" maxlength="80" />
                        <x-field name="existing_site" :label="txt('project-brief.existing-website')" inputmode="url" maxlength="200" />
                    </div>
                    <div class="form-row">
                        <x-field name="budget" :label="txt('project-brief.estimated-budget')" type="select">
                            <option value="">{{ txt('project-brief.select-a-range') }}</option>
                            @foreach ($contact['budgets'] as $b)<option value="{{ $b }}" @selected(old('budget') === $b)>{{ $b }}</option>@endforeach
                        </x-field>
                        <x-field name="timeline" :label="txt('project-brief.project-timeline')" type="select">
                            <option value="">{{ txt('project-brief.select-a-timeline') }}</option>
                            @foreach ($contact['timelines'] as $t)<option value="{{ $t }}" @selected(old('timeline') === $t)>{{ $t }}</option>@endforeach
                        </x-field>
                    </div>
                    <x-field name="requirements" :label="txt('project-brief.additional-requirements')" type="textarea" rows="3" maxlength="3000" />
                    <div class="field">
                        <label for="f-attachments">{{ txt('project-brief.attachments') }} <span class="opt">{{ txt('project-brief.optional') }}</span></label>
                        <input class="input" id="f-attachments" name="attachments[]" type="file" multiple data-max-files="3" data-max-mb="4" aria-describedby="f-attachments-hint"
                            accept=".{{ str_replace(',', ',.', \App\Http\Requests\ProjectBriefRequest::FILE_TYPES) }}">
                        <span class="field-hint" id="f-attachments-hint">{{ txt('project-brief.up-to-3-files-4-mb') }}</span>
                        @foreach (collect($errors->get('attachments*'))->flatten()->unique() as $message)<span class="field-error">{{ $message }}</span>@endforeach
                    </div>
                    @include('partials.form-verify')
                    <div class="brief-nav">
                        <button class="btn btn--outline" type="button" data-step-back>{{ txt('project-brief.back') }}</button>
                        <button class="btn btn--primary" type="submit" data-loading-text="{{ txt('project-brief.sending') }}">
                            <span data-label>{{ txt('project-brief.send-project-brief') }}</span> <x-icon name="arrow-right" class="icon-arrow" /><span class="spinner" aria-hidden="true"></span>
                        </button>
                    </div>
                </fieldset>
            </form>
        </div>

        <div class="stack">
            <div class="aside-card aside-card--teal">
                <h2>{{ txt('project-brief.what-happens-next') }}</h2>
                <ol class="check-list">
                    <li><x-icon name="check-circle" /><span>{{ txt('project-brief.we-review-your-brief') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('project-brief.we-reply-to-clarify-details-or') }}</span></li>
                    <li><x-icon name="check-circle" /><span>{{ txt('project-brief.you-receive-a-recommended-approach-and') }}</span></li>
                </ol>
            </div>
            <div class="aside-card">
                <h2>{{ txt('project-brief.prefer-something-quicker') }}</h2>
                <ul class="aside-links">
                    <li><a href="{{ route('server-enquiry') }}">{{ txt('project-brief.server-or-hosting-enquiry') }} <x-icon name="arrow-right" /></a></li>
                    <li><a href="{{ route('contact') }}">{{ txt('project-brief.send-a-short-message') }} <x-icon name="arrow-right" /></a></li>
                    @if ($contact['phone'])<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ txt('project-brief.call') }} {{ $contact['phone'] }} <x-icon name="phone" /></a></li>@endif
                    @if ($wa = whatsapp_url(txt('project-brief.hello-apark-it-solutions-i-would')))<li><a href="{{ $wa }}" target="_blank" rel="noopener">{{ txt('project-brief.chat-on-whatsapp') }} <x-icon name="whatsapp" /></a></li>@endif
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
