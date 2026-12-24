<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @include('partials.seo', ['seo' => $seo ?? \App\Support\Seo::make()])
    <link rel="preload" href="{{ asset('assets/fonts/inter-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/montserrat-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    @if (config('site.inline_css'))
        <style>{{ inline_css() }}</style>
    @else
        <link rel="stylesheet" href="{{ asset_v('assets/css/app.min.css') }}">
    @endif
    <link rel="icon" href="{{ asset_v('assets/img/brand/favicon-48.png') }}" type="image/png" sizes="48x48">
    <link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset_v('assets/img/brand/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="apple-mobile-web-app-title" content="{{ config('site.short_name') }}">
    <meta name="application-name" content="{{ config('site.short_name') }}">
    <meta name="theme-color" content="#0F766E">
    @stack('head')
    <script src="{{ asset_v('assets/js/app.js') }}" defer></script>
    @if ((config('site.analytics.ga4') || config('site.analytics.ads_id')) && config('site.indexable'))
        <script src="{{ asset_v('assets/js/analytics.js') }}" data-ga4="{{ config('site.analytics.ga4') }}" data-ads="{{ config('site.analytics.ads_id') }}" data-ads-lead="{{ config('site.analytics.ads_lead_label') }}"
            @if (config('site.analytics.require_consent')) data-consent="{{ route('legal.cookies') }}" data-consent-text="{{ txt('common.we-would-like-to-use-analytics') }}" data-consent-labels="{{ txt('common.accept') }}|{{ txt('common.decline') }}|{{ txt('common.cookie-policy') }}" @endif defer></script>
    @endif
</head>
<body>
    <a class="skip-link" href="#main">{{ txt('common.skip-to-content') }}</a>
    @include('partials.header')

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @if ($wa = whatsapp_url(txt('common.hello-apark-it-solutions-i-would')))
        <a class="wa-float" href="{{ $wa }}" target="_blank" rel="noopener">
            <x-icon name="whatsapp" /><span class="visually-hidden">{{ txt('common.chat-with-apark-it-solutions-on') }}</span>
        </a>
    @endif
</body>
</html>
