<?php

namespace App\Support;

/** The built-in legal pages (Blade views) as Markdown, so the admin can start from the current text. */
class LegalText
{
    public static function builtIn(string $page): string
    {
        $custom = config('site.legal.'.$page);
        config(['site.legal.'.$page => null]);
        $html = view('pages.legal.'.$page, ['page' => $page, 'title' => '', 'seo' => Seo::make('', ''), 'name' => config('site.name')])->renderSections()['legal'] ?? '';
        config(['site.legal.'.$page => $custom]);

        $html = preg_replace('/<!--.*?-->/s', '', $html);
        $html = preg_replace_callback('#<table>(.*?)</table>#s', function ($m) {
            preg_match_all('#<tr>(.*?)</tr>#s', $m[1], $rows);
            $lines = array_map(function ($r) {
                preg_match_all('#<t[hd]>(.*?)</t[hd]>#s', $r, $cells);

                return '| '.implode(' | ', array_map('trim', $cells[1])).' |';
            }, $rows[1]);
            array_splice($lines, 1, 0, [preg_replace('/[^|]+/', ' --- ', $lines[0])]);

            return "\n".implode("\n", $lines)."\n\n";
        }, $html);
        $html = preg_replace('#<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>#s', '[$2]($1)', $html);
        $html = preg_replace(['#</?strong>#', '#</?code>#', '#<h2>(.*?)</h2>#s', '#\s*<li>(.*?)</li>#s', '#</(p|ul|ol)>#'], ['**', '`', "\n## $1\n\n", "\n- $1", "\n\n"], $html);

        return trim(preg_replace(['/[ \t]+$/m', '/^[ \t]+/m', '/\n{3,}/'], ['', '', "\n\n"], html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
    }
}
