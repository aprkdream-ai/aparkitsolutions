Thank you, {{ $data['name'] }}!

{!! txt('email.we-have-received-your-enquiry-and') !!}

@if (! empty($data['service_title']))Service: {{ $data['service_title'] }}
@endif
@if (! empty($data['company']))Company: {{ $data['company'] }}
@endif
Submitted: {{ now()->timezone('Asia/Kolkata')->format('j M Y, g:i A') }} IST

{!! txt('email.what-happens-next') !!}
1. {!! txt('email.we-review-your-requirements') !!}
2. {!! txt('email.we-reply-to-clarify-details-or') !!}
3. {!! txt('email.you-receive-a-recommended-approach-and') !!}

Need to add something? Simply reply to this email{{ config('site.contact.phone') ? ' or call us at '.config('site.contact.phone') : '' }}.

{{ config('site.name') }} | {{ url('/') }}
You are receiving this email because this address was used on the contact form at {{ preg_replace('#^https?://#', '', url('/')) }}. If this wasn't you, please ignore it.
