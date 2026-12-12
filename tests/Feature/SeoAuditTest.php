<?php

namespace Tests\Feature;

use App\Support\Content;
use App\Support\Seo;
use Tests\TestCase;

/** Regression tests for the SEOptimer audit fixes (2026-10-20). */
class SeoAuditTest extends TestCase
{
    protected function allPublicUrls(): array
    {
        $urls = ['/', '/about', '/services', '/portfolio', '/industries', '/blog', '/contact', '/privacy-policy', '/terms-and-conditions', '/cookie-policy'];
        foreach (Content::services() as $s) {
            $urls[] = parse_url(service_url($s), PHP_URL_PATH);
        }
        foreach (array_keys(Content::list('markets')) as $m) {
            $urls[] = '/software-development-company-'.$m;
        }
        $urls[] = '/server-enquiry';
        foreach (Content::industries() as $i) {
            $urls[] = '/industries/'.$i['slug'];
        }
        foreach (Content::projects() as $p) {
            $urls[] = '/portfolio/'.$p['slug'];
        }
        foreach (Content::posts() as $p) {
            $urls[] = '/blog/'.$p['slug'];
        }

        return $urls;
    }

    public function test_every_page_has_title_and_description_within_recommended_lengths(): void
    {
        foreach ($this->allPublicUrls() as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('#<title>(.*?)</title>#s', $html, $t);
            preg_match('#<meta name="description" content="(.*?)">#s', $html, $d);
            $tl = mb_strlen(html_entity_decode($t[1]));
            $dl = mb_strlen(html_entity_decode($d[1]));
            $this->assertTrue($tl >= 30 && $tl <= Seo::TITLE_MAX, "{$url}: title length {$tl}");
            $this->assertTrue($dl >= Seo::DESC_MIN && $dl <= Seo::DESC_MAX, "{$url}: description length {$dl}");
        }
    }

    public function test_home_keywords_are_aligned_across_title_description_and_headings(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('#<title>(.*?)</title>#s', $html, $t);
        preg_match('#<meta name="description" content="(.*?)">#s', $html, $d);
        preg_match('#class="hero-kicker">(.*?)</p>#s', $html, $kicker);
        preg_match('#<h2>Custom software.*?</h2>#s', $html, $h2);
        // The H1 is a positioning statement, so the kicker directly above it and an H2 carry the keyword.
        foreach ([$t[1], $kicker[1], strip_tags($h2[0])] as $text) {
            $this->assertStringContainsStringIgnoringCase('custom software', $text);
        }
        $this->assertStringContainsStringIgnoringCase('custom software development', $t[1]);
        $this->assertStringContainsStringIgnoringCase('custom software', $d[1]);
    }

    public function test_no_plain_text_email_addresses_in_html(): void
    {
        config(['site.contact.email' => 'info@aparkitsolutions.com']);
        foreach (['/', '/contact', '/privacy-policy', '/about'] as $url) {
            $html = $this->get($url)->getContent();
            $this->assertDoesNotMatchRegularExpression('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[a-z]{2,}/', $html, $url);
        }
        $this->get('/contact')->assertSee('&#105;&#110;&#102;&#111;&#64;', false); // "info@" as character references
    }

    public function test_address_is_marked_up_as_postal_address(): void
    {
        config(['site.contact.address_parts' => ['street' => 'College Road, Bilaunji', 'locality' => 'Waidhan', 'region' => 'Madhya Pradesh', 'postal_code' => '486886', 'country' => 'IN', 'lat' => null, 'lng' => null], 'site.contact.address' => 'x']);
        $this->get('/')->assertSee('itemtype="https://schema.org/PostalAddress"', false)->assertSee('<span itemprop="postalCode">486886</span>', false);
    }

    public function test_llms_txt(): void
    {
        $res = $this->get('/llms.txt')->assertOk();
        $this->assertStringStartsWith('text/plain', $res->headers->get('Content-Type'));
        $body = $res->getContent();
        $this->assertStringStartsWith('# '.config('site.name'), $body);
        $this->assertStringContainsString('## Services', $body);
        $this->assertStringContainsString(route('services.show', 'custom-software-development'), $body);
        $this->assertStringNotContainsString('admin@gmail.com', $body);
    }

    public function test_public_pages_are_sessionless_and_cacheable_but_contact_keeps_its_session(): void
    {
        $home = $this->get('/');
        $this->assertEmpty($home->headers->getCookies(), 'Public pages must not set cookies');
        $this->assertStringContainsString('s-maxage', $home->headers->get('Cache-Control'));

        $contact = $this->get('/contact');
        $this->assertNotEmpty($contact->headers->getCookies(), 'Contact page needs the session cookie for CSRF');
        $this->assertStringNotContainsString('public', (string) $contact->headers->get('Cache-Control'));
    }

    public function test_css_is_inlined_with_absolute_font_urls(): void
    {
        config(['site.inline_css' => true]);
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('<style>', $html);
        $this->assertStringNotContainsString('app.min.css', $html);
        $this->assertStringContainsString(asset('assets/fonts').'/inter-var.woff2', $html);
        $this->assertStringNotContainsString('../fonts/', $html);
    }

    public function test_home_heading_count_is_proportionate(): void
    {
        $count = preg_match_all('/<h[1-6][\s>]/', $this->get('/')->getContent());
        $this->assertLessThanOrEqual(16, $count, "Home has {$count} headings; keep card labels as plain text");
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $this->get('/')->getContent()));
    }

    public function test_home_anchor_texts_are_unique_and_never_empty(): void
    {
        preg_match_all('#<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>#s', $this->get('/')->getContent(), $m);
        $text = fn ($t) => preg_replace('/<img[^>]*\balt="([^"]*)"[^>]*>/', ' $1 ', $t); // crawlers use alt as link text
        $texts = array_map(fn ($t) => mb_strtolower(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($text($t)))))), $m[2]);
        $this->assertNotContains('', $texts, 'Icon-only links need visually hidden text');
        $dupes = array_keys(array_filter(array_count_values($texts), fn ($n) => $n > 1));
        $this->assertSame([], $dupes, 'Duplicate anchor texts: '.implode(', ', $dupes));
    }

    public function test_home_h1_words_appear_in_the_body_text(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('#<h1>(.*?)</h1>#s', $html, $h1);
        preg_match_all('#<p[^>]*>(.*?)</p>#s', substr($html, strpos($html, '</h1>')), $paragraphs);
        $body = mb_strtolower(strip_tags(implode(' ', $paragraphs[1])));
        foreach (str_word_count(mb_strtolower(strip_tags($h1[1])), 1) as $word) {
            $this->assertStringContainsString($word, $body, "H1 word \"{$word}\" is missing from the body text");
        }
    }

    public function test_solutions_page_links_each_destination_once(): void
    {
        preg_match('#<main.*?</section>.*?</section>#s', $this->get('/solutions')->getContent(), $m);
        preg_match_all('#href="([^"]+/(?:services|portfolio)/[^"]+)"#', $m[0], $links);
        $this->assertSame(array_unique($links[1]), $links[1]);
    }

    public function test_pages_offer_social_sharing(): void
    {
        foreach (['/', '/services/custom-software-development', '/blog/website-vs-web-application'] as $url) {
            $html = $this->get($url)->getContent();
            foreach (['linkedin.com/sharing/share-offsite', 'facebook.com/sharer', 'wa.me/?text='] as $needle) {
                $this->assertStringContainsString($needle, $html, "{$url} is missing {$needle}");
            }
            $this->assertSame(3, substr_count($html, 'Share this page on'), "{$url} should have exactly one share bar");
            $this->assertStringNotContainsString('twitter.com', $html, "{$url}: X/Twitter is disabled for now");
        }
    }

    public function test_mobile_viewport_supports_edge_to_edge_browsers(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('viewport-fit=cover', $html, 'Needed so env(safe-area-inset-top) keeps the sticky header below the status bar');
        $this->assertStringContainsString('padding-top:env(safe-area-inset-top', str_replace(' ', '', $html));
        $this->assertStringContainsString('overflow-x:clip', str_replace(' ', '', $html), 'overflow-x:hidden on body breaks the sticky header in some mobile browsers');
    }

    public function test_every_image_has_descriptive_alt_text(): void
    {
        foreach (['/', '/about', '/portfolio', '/contact'] as $url) {
            preg_match_all('/<img\b[^>]*>/', $this->get($url)->getContent(), $m);
            foreach ($m[0] as $img) {
                $this->assertMatchesRegularExpression('/\balt="[^"]{3,}"/', $img, "{$url}: image without descriptive alt: {$img}");
            }
        }
    }

    public function test_web_app_manifest_for_installed_pwa(): void
    {
        $res = $this->get('/manifest.json')->assertOk();
        $this->assertStringStartsWith('application/manifest+json', $res->headers->get('Content-Type'));
        $m = $res->json();
        $this->assertSame('/', $m['start_url']);
        $this->assertSame('standalone', $m['display']);
        $this->assertSame(config('site.name'), $m['name']);
        $purposes = array_column($m['icons'], 'purpose');
        $this->assertContains('maskable', $purposes);
        $this->assertContains('512x512', array_column($m['icons'], 'sizes'));
        foreach ($m['icons'] as $icon) {
            $path = public_path(parse_url($icon['src'], PHP_URL_PATH));
            $this->assertFileExists($path);
            [$w, $h] = getimagesize($path);
            $this->assertSame($icon['sizes'], "{$w}x{$h}");
        }
        $this->get('/')->assertSee('<link rel="manifest" href="'.route('manifest').'">', false);
    }
}
