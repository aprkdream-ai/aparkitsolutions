<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Content repository. With CONTENT_DATABASE=true entries come from the database (see Cms, edited in /admin);
 * otherwise from content/*.php (arrays) and content/blog/*.md, which are also the import source.
 * Entries flagged 'draft' => true are hidden unless config('site.show_drafts') is enabled.
 */
class Content
{
    protected static array $loaded = [];

    public static function path(string $file = ''): string
    {
        return base_path('content'.($file !== '' ? '/'.$file : ''));
    }

    /** Raw entries of a content/{name}.php file, keyed by slug, drafts filtered. */
    public static function collection(string $name): Collection
    {
        return static::all($name)->filter(fn ($i) => static::visible($i));
    }

    /** All entries of a keyed collection, drafts included, from the database or the bundled files. */
    public static function all(string $name): Collection
    {
        if ($name === 'posts') {
            return collect(Cms::posts() ?? static::filePosts())->keyBy('slug');
        }

        return static::$loaded[$name] ??= collect(Cms::entries($name) ?? require static::path($name.'.php'))
            ->map(fn (array $item, $slug) => $item + ['slug' => $slug, 'draft' => false]);
    }

    /** Plain list/map files (faqs, tech, team, testimonials). */
    public static function list(string $name): array
    {
        return static::$loaded['list:'.$name] ??= static::databaseList($name) ?? require static::path($name.'.php');
    }

    protected static function databaseList(string $name): ?array
    {
        $entries = Cms::entries($name);

        return match (true) {
            $entries === null => null,
            $name === 'tech' => collect($entries)->mapWithKeys(fn ($e) => [$e['title'] => $e['items']])->all(),
            $name === 'service-groups' => collect($entries)->map(fn ($e, $slug) => $e + ['slug' => $slug])->values()->all(),
            in_array($name, ['faqs', 'team', 'testimonials']) => array_values($entries),
            default => $entries,
        };
    }

    /** A page text: the admin's version, or the default in content/texts.php. */
    public static function text(string $key): string
    {
        static::$loaded['texts'] ??= require static::path('texts.php');

        return (string) (Cms::setting('txt.'.$key) ?? static::$loaded['texts'][$key] ?? '');
    }

    public static function flush(): void
    {
        static::$loaded = [];
    }

    public static function visible(array $item): bool
    {
        return empty($item['draft']) || config('site.show_drafts');
    }

    public static function services(): Collection
    {
        return static::collection('services')->filter(fn ($s) => $s['enabled'] ?? true);
    }

    public static function projects(): Collection
    {
        return static::collection('projects');
    }

    public static function industries(): Collection
    {
        return static::collection('industries');
    }

    /** Business challenges (content/solutions.php) with their services and projects resolved; hidden entries drop out. */
    public static function solutions(): Collection
    {
        return collect(static::list('solutions'))->map(fn (array $s, string $slug) => [
            'slug' => $slug,
            'services' => collect($s['services'])->map(fn ($x) => static::find('services', $x))->filter()->values(),
            'projects' => collect($s['projects'] ?? [])->map(fn ($x) => static::find('projects', $x))->filter()->values(),
        ] + $s);
    }

    /** Services grouped for display (content/service-groups.php); a service missing from every group goes last. */
    public static function serviceGroups(): Collection
    {
        $services = static::services();
        $groups = collect(static::list('service-groups'))->map(fn (array $g) => $g + [
            'items' => collect($g['services'])->map(fn ($slug) => $services->get($slug))->filter()->values(),
        ]);
        $listed = $groups->flatMap(fn ($g) => $g['services'])->all();

        return $groups->map(function (array $g, int $i) use ($groups, $services, $listed) {
            return $i === $groups->keys()->last() ? ['items' => $g['items']->merge($services->except($listed)->values())] + $g : $g;
        })->filter(fn ($g) => $g['items']->isNotEmpty())->values();
    }

    public static function find(string $collection, string $slug): ?array
    {
        $items = $collection === 'services' ? static::services() : static::collection($collection);

        return $items->get($slug);
    }

    /** Published blog posts, newest first. */
    public static function posts(): Collection
    {
        return collect(Cms::posts() ?? static::filePosts())
            ->filter(fn ($p) => static::visible($p) && $p['date'] <= now()->toDateString())
            ->sortByDesc('date')
            ->values();
    }

    /** Parsed Markdown files, cached and invalidated by file mtimes. */
    protected static function filePosts(): array
    {
        $files = glob(static::path('blog/*.md')) ?: [];
        $signature = md5(implode('|', array_map(fn ($f) => $f.filemtime($f), $files)));

        return static::$loaded['blog:'.$signature] ??= Cache::rememberForever(
            'content.blog.v2.'.$signature,
            fn () => collect($files)->map(fn ($f) => static::parsePost($f))->filter()->values()->all()
        );
    }

    public static function post(string $slug): ?array
    {
        return static::posts()->firstWhere('slug', $slug);
    }

    public static function blogCategories(): Collection
    {
        return static::posts()->pluck('category')->unique()->mapWithKeys(fn ($c) => [Str::slug($c) => $c])->sort();
    }

    /** Parses "--- key: value ---" front matter followed by a Markdown body. */
    protected static function parsePost(string $file): ?array
    {
        $raw = file_get_contents($file);
        if (! preg_match('/\A---\R(.*?)\R---\R(.*)\z/s', $raw, $m)) {
            return null;
        }

        $meta = [];
        foreach (preg_split('/\R/', $m[1]) as $line) {
            if (preg_match('/^([a-z_]+):\s*(.*)$/', trim($line), $kv)) {
                $meta[$kv[1]] = trim($kv[2], " \"'");
            }
        }

        $csv = fn (string $k) => array_values(array_filter(array_map('trim', explode(',', $meta[$k] ?? ''))));

        return static::makePost([
            'tags' => $csv('tags'),
            'services' => $csv('services'),
            'draft' => filter_var($meta['draft'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'date' => $meta['date'] ?? date('Y-m-d', filemtime($file)),
        ] + $meta, $m[2], $meta['slug'] ?? Str::slug(preg_replace('/^\d{4}-\d{2}-\d{2}-/', '', basename($file, '.md'))));
    }

    /** Builds the post array used by the views from its fields and Markdown body. */
    public static function makePost(array $meta, string $body, string $slug): array
    {
        return [
            'slug' => $slug,
            'title' => $meta['title'] ?? 'Untitled',
            'description' => $meta['description'] ?? Str::limit(strip_tags(Str::markdown($body)), 155),
            'date' => $meta['date'] ?? now()->toDateString(),
            'updated' => $meta['updated'] ?? null,
            'author' => $meta['author'] ?? 'apark-team',
            'category' => $meta['category'] ?? 'Insights',
            'tags' => $meta['tags'] ?? [],
            'services' => $meta['services'] ?? [],
            'image' => $meta['image'] ?? null,
            'image_alt' => $meta['image_alt'] ?? null,
            'draft' => (bool) ($meta['draft'] ?? false),
            'reading_time' => max(1, (int) round(str_word_count(strip_tags($body)) / 220)),
            'body' => $body,
            'html' => Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
        ];
    }
}
