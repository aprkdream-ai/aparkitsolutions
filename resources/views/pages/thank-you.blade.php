@extends('layouts.app')

@section('content')
<x-page-hero :seo="$seo" :eyebrow="txt('thank-you.enquiry-received')" :title="txt('thank-you.thank-you-we-have-your-enquiry')"
    :lead="txt('thank-you.we-will-review-the-details-and')">
    <div class="btn-row">
        <a class="btn btn--primary" href="{{ route('portfolio.index') }}">{{ txt('thank-you.see-our-work') }} <x-icon name="arrow-right" class="icon-arrow" /></a>
        @if ($meeting = config('site.contact.meeting_url'))<a class="btn btn--outline" href="{{ $meeting }}" target="_blank" rel="noopener" data-meeting><x-icon name="calendar" /> {{ txt('thank-you.book-a-call') }}</a>@endif
    </div>
</x-page-hero>

<section class="section">
    <div class="container prose">
        <h2 class="mt-0">{{ txt('thank-you.what-happens-next') }}</h2>
        <ol>
            <li>{{ txt('thank-you.we-read-your-enquiry-and-check') }}</li>
            <li>{{ txt('thank-you.we-reply-to-clarify-details-or') }}</li>
            <li>{{ txt('thank-you.you-receive-a-recommended-approach-and') }}</li>
        </ol>
        <p>{{ txt('thank-you.no-email-from-us-check-your') }}</p>
    </div>
</section>
@endsection
