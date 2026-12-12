@props([
    'title' => 'Have a Business Challenge? Let’s Build the Right Solution.',
    'text' => 'Tell us what is slowing your business down. We will review your requirements and suggest a practical way forward.',
    'service' => null,
    'server' => false,
])
<section class="section section--tight">
    <div class="container">
        <div class="cta-band">
            <p class="eyebrow">{{ config('site.slogans.1') }}</p>
            <h2>{{ $server ? 'Need a Dependable Server Partner?' : $title }}</h2>
            <p>{{ $server ? 'Tell us what you run and what is going wrong. We will suggest a one-off fix or a monthly plan, whichever fits.' : $text }}</p>
            <div class="btn-row">
                <a class="btn btn--light" href="{{ route($server ? 'server-enquiry' : 'project-brief', $service ? ['service' => $service] : []) }}">{{ $server ? 'Send a Server Enquiry' : 'Send Your Project Brief' }} <x-icon name="arrow-right" class="icon-arrow" /></a>
                @if ($meeting = config('site.contact.meeting_url'))
                    <a class="btn btn--ghost-light" href="{{ $meeting }}" target="_blank" rel="noopener" data-meeting><x-icon name="calendar" /> Book a Call</a>
                @endif
                @if ($wa = whatsapp_url())
                    <a class="btn btn--ghost-light" href="{{ $wa }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Chat on WhatsApp</a>
                @elseif ($email = config('site.contact.email'))
                    <a class="btn btn--ghost-light" href="mailto:{{ email_obfuscate($email) }}"><x-icon name="mail" /> {{ email_obfuscate($email) }}</a>
                @else
                    <a class="btn btn--ghost-light" href="{{ route('services.index') }}">View All Services</a>
                @endif
            </div>
        </div>
    </div>
</section>
