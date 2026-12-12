@props([
    'title' => txt('common.have-a-business-challenge-lets-build'),
    'text' => txt('common.tell-us-what-is-slowing-your'),
    'service' => null,
    'server' => false,
])
<section class="section section--tight">
    <div class="container">
        <div class="cta-band">
            <p class="eyebrow">{{ config('site.slogans.1') }}</p>
            <h2>{{ $server ? txt('common.need-a-dependable-server-partner') : $title }}</h2>
            <p>{{ $server ? txt('common.tell-us-what-you-run-and') : $text }}</p>
            <div class="btn-row">
                <a class="btn btn--light" href="{{ route($server ? 'server-enquiry' : 'project-brief', $service ? ['service' => $service] : []) }}">{{ $server ? txt('common.send-a-server-enquiry') : txt('common.send-your-project-brief') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
                @if ($meeting = config('site.contact.meeting_url'))
                    <a class="btn btn--ghost-light" href="{{ $meeting }}" target="_blank" rel="noopener" data-meeting><x-icon name="calendar" /> {{ txt('common.book-a-call') }}</a>
                @endif
                @if ($wa = whatsapp_url())
                    <a class="btn btn--ghost-light" href="{{ $wa }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ txt('common.chat-on-whatsapp') }}</a>
                @elseif ($email = config('site.contact.email'))
                    <a class="btn btn--ghost-light" href="mailto:{{ email_obfuscate($email) }}"><x-icon name="mail" /> {{ email_obfuscate($email) }}</a>
                @else
                    <a class="btn btn--ghost-light" href="{{ route('services.index') }}">{{ txt('common.view-all-services') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
