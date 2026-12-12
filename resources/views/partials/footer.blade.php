@php($contact = config('site.contact'))
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <x-brand footer />
                <p>{{ txt('common.a-software-development-and-it-infrastructure') }}</p>
                <p class="footer-slogan">{{ config('site.slogans.1') }}</p>
                @if (config('site.social'))
                    <div class="socials">
                        @foreach (config('site.social') as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener me"><x-icon :name="$network" /><span class="visually-hidden">{{ txt('common.follow') }} {{ config('site.name') }} {{ txt('common.on') }} {{ $network }}</span></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <p class="footer-title">{{ txt('common.services') }}</p>
                <ul class="footer-links">
                    @foreach ($footerServices->only(config('site.footer_services')) as $s)
                        <li><a href="{{ service_url($s) }}">{{ $s['short'] ?? $s['title'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('services.index') }}">{{ txt('common.browse-all-services') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="footer-title">{{ txt('common.company') }}</p>
                <ul class="footer-links">
                    <li><a href="{{ route('about') }}">{{ txt('common.about-us') }}</a></li>
                    @foreach ($navItems->whereNotIn('route', ['home', 'services.index', 'about', 'contact']) as $item)
                        <li><a href="{{ route($item['route']) }}">{{ ($item['footer'] ?? null) ?: $item['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('market', 'india') }}">{{ txt('common.software-development-in-india') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ txt('common.contact-us') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="footer-title">{{ txt('common.get-in-touch') }}</p>
                <ul class="footer-links footer-contact">
                    @if ($contact['email'])
                        <li><x-icon name="mail" /><a href="mailto:{{ email_obfuscate($contact['email']) }}">{{ email_obfuscate($contact['email']) }}</a></li>
                    @endif
                    @if ($contact['phone'])
                        <li><x-icon name="phone" /><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></li>
                    @endif
                    @if ($contact['address'])
                        <li itemscope itemtype="https://schema.org/Organization"><meta itemprop="name" content="{{ config('site.name') }}"><x-icon name="map-pin" />@include('partials.postal-address')</li>
                    @endif
                    <li><x-icon name="message" /><a href="{{ route('project-brief') }}">{{ txt('common.send-us-your-project-details') }}</a></li>
                    <li><x-icon name="database" /><a href="{{ route('server-enquiry') }}">{{ txt('common.request-server-support') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('site.legal_name') }}{{ txt('common.all-rights-reserved') }}</p>
            @unless (request()->routeIs('blog.show'))
                @include('partials.share', ['class' => 'share--footer'])
            @endunless
            <ul>
                <li><a href="{{ route('legal.privacy') }}">{{ txt('common.privacy-policy') }}</a></li>
                <li><a href="{{ route('legal.terms') }}">{{ txt('common.terms-conditions') }}</a></li>
                <li><a href="{{ route('legal.cookies') }}">{{ txt('common.cookie-policy') }}</a></li>
                @if ((config('site.analytics.ga4') || config('site.analytics.ads_id')) && config('site.analytics.require_consent') && config('site.indexable'))<li><button type="button" class="link-btn" data-consent-open>{{ txt('common.cookie-settings') }}</button></li>@endif
                <li><a href="{{ route('sitemap') }}">{{ txt('common.sitemap') }}</a></li>
            </ul>
        </div>
    </div>
</footer>
