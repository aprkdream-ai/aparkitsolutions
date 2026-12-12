<?php

namespace App\Support;

use App\Models\ContentEntry;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Database content, read as one cached snapshot so public pages run no queries.
 * Off (CONTENT_DATABASE=false) or not imported yet: the site uses the files in content/.
 */
class Cms
{
    protected const CACHE_KEY = 'cms.snapshot';

    protected static ?array $snapshot = null;

    /** Config values before overrides, so a setting equal to its .env value is not stored. */
    protected static array $baseline = [];

    public static function enabled(): bool
    {
        return (bool) config('site.content_database');
    }

    protected static function snapshot(): array
    {
        if (! static::enabled()) {
            return ['entries' => [], 'settings' => [], 'posts' => []];
        }
        if (static::$snapshot !== null) {
            return static::$snapshot;
        }

        try {
            return static::$snapshot = Cache::rememberForever(self::CACHE_KEY, function () {
                $entries = ContentEntry::orderBy('position')->orderBy('id')->get()->groupBy('collection')
                    ->map(fn ($rows) => $rows->mapWithKeys(fn ($r) => [$r->slug => $r->data])->all())->all();

                return [
                    'entries' => $entries,
                    'settings' => Setting::all()->mapWithKeys(fn ($s) => [$s->key => $s->value])->all(),
                    'posts' => collect($entries['posts'] ?? [])->map(fn ($p, $slug) => Content::makePost($p, $p['body'] ?? '', $slug))->values()->all(),
                ];
            });
        } catch (Throwable $e) {
            report($e); // keep the public site up on the bundled content

            return static::$snapshot = ['entries' => [], 'settings' => [], 'posts' => []];
        }
    }

    /** Entries of a collection keyed by slug, or null when the files in content/ should be used. */
    public static function entries(string $collection): ?array
    {
        $entries = static::snapshot()['entries'];

        return $entries ? ($entries[$collection] ?? []) : null;
    }

    public static function posts(): ?array
    {
        return static::snapshot()['entries'] ? static::snapshot()['posts'] : null;
    }

    public static function setting(string $key): mixed
    {
        return static::snapshot()['settings'][$key] ?? null;
    }

    public static function baseline(string $key): mixed
    {
        return array_key_exists($key, static::$baseline) ? static::$baseline[$key] : config('site.'.$key);
    }

    /** Applies saved "site.*" settings over config/site.php. */
    public static function applySettings(): void
    {
        foreach (static::$baseline as $key => $value) {
            config(['site.'.$key => $value]);
        }
        static::$baseline = [];

        foreach (static::snapshot()['settings'] as $key => $value) {
            if (str_starts_with($key, 'site.')) {
                static::$baseline[substr($key, 5)] = config($key);
                config([$key => $value]);
            }
        }
        config(['site.social' => array_filter(config('site.social'))]);
    }

    /** Stores an override, or removes it when the value is the default again. */
    public static function put(string $key, mixed $value, mixed $default): void
    {
        if ($value === $default || (blank($value) && blank($default) && ! is_bool($value))) {
            Setting::whereKey($key)->delete();
        } else {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        static::$snapshot = null;
        Content::flush();
    }
}
