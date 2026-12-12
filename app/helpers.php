<?php

use App\Support\Content;
use Illuminate\Support\HtmlString;

if (! function_exists('asset_v')) {
    /** Asset URL with a file-modification version for long-term browser caching. */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('inline_css')) {
    /** Minified site CSS for inlining in <head> (removes the render-blocking stylesheet request). */
    function inline_css(): HtmlString
    {
        static $css;
        $css ??= str_replace('url("../fonts/', 'url("'.asset('assets/fonts').'/', (string) @file_get_contents(public_path('assets/css/app.min.css')));

        return new HtmlString($css);
    }
}

if (! function_exists('email_obfuscate')) {
    /**
     * Encodes an email address as HTML character references: browsers render it and follow mailto:
     * links normally, but naive scrapers searching the HTML for "name@domain" don't find it.
     */
    function email_obfuscate(?string $email): HtmlString
    {
        $out = '';
        foreach (mb_str_split((string) $email) as $ch) {
            $out .= '&#'.mb_ord($ch).';';
        }

        return new HtmlString($out);
    }
}

if (! function_exists('service_url')) {
    /** Canonical URL of a service: entries with 'root' => true live at /{slug}, the rest at /services/{slug}. */
    function service_url(array $service): string
    {
        return empty($service['root']) ? route('services.show', $service['slug']) : route('landing', $service['slug']);
    }
}

if (! function_exists('service_link')) {
    /** URL of a service by slug; the services page if it has been hidden or removed. */
    function service_link(string $slug): string
    {
        $service = Content::find('services', $slug);

        return $service ? service_url($service) : route('services.index');
    }
}

if (! function_exists('txt')) {
    /** Editable page text (content/texts.php, overridden in /admin). Escape it with {{ }}. */
    function txt(string $key): string
    {
        return Content::text($key);
    }
}

if (! function_exists('txt_html')) {
    /** Editable text where **bold** becomes <strong>. Everything else is escaped. */
    function txt_html(string $key): HtmlString
    {
        return new HtmlString(preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', e(txt($key))));
    }
}

if (! function_exists('enquiry_url')) {
    /** Where a service's call to action leads: the server enquiry form or the project brief, prefilled. */
    function enquiry_url(array $service): string
    {
        return route(($service['form'] ?? null) === 'server' ? 'server-enquiry' : 'project-brief', ['service' => $service['slug']]);
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $text = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) config('site.contact.whatsapp'));

        return $number ? 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '') : null;
    }
}
