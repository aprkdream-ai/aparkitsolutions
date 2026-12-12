@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" eyebrow="Enquiry received" title="Thank you. We have your enquiry."
    lead="We will review the details and reply by email with questions or suggested next steps.">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('portfolio.index') }}">See our work <x-icon name="arrow-right" class="icon-arrow" /></a>
        @if ($meeting = config('site.contact.meeting_url'))<a class="btn btn--outline" href="{{ $meeting }}" target="_blank" rel="noopener" data-meeting><x-icon name="calendar" /> Book a call</a>@endif
    </div>
</x-page-hero>

<section class="section">
    <div class="container prose">
        <h2 class="mt-0">What happens next</h2>
        <ol>
            <li>We read your enquiry and check whether we are the right fit.</li>
            <li>We reply to clarify details or arrange a call.</li>
            <li>You receive a recommended approach and a written estimate.</li>
        </ol>
        <p>No email from us? Check your spam folder, or use the WhatsApp and phone links below.</p>
    </div>
</section>
@endsection
