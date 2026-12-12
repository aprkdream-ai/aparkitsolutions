<?php

use App\Models\ContentEntry;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\AdminSchema;
use App\Support\Cms;
use App\Support\Content;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/*
| Minify app.css and admin.css → *.min.css (no Node toolchain needed).
| Run after every CSS change; the layouts load the .min files.
*/
Artisan::command('assets:build', function () {
    foreach (['app', 'admin'] as $name) {
        $src = public_path("assets/css/{$name}.css");
        $css = file_get_contents($src);

        // Protect strings and url() contents, then minify.
        $keep = [];
        $css = preg_replace_callback('/("([^"\\\\]|\\\\.)*"|\'([^\'\\\\]|\\\\.)*\'|url\([^)]*\))/', function ($m) use (&$keep) {
            $keep[] = $m[0];

            return '___K'.(count($keep) - 1).'___';
        }, $css);
        $css = preg_replace('!/\*.*?\*/!s', '', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        $css = preg_replace('/\s*([{};,>])\s*/', '$1', $css);
        $css = preg_replace('/:\s+/', ':', $css);
        $css = str_replace(';}', '}', $css);
        // Restore spaces required inside selectors like ":not(x) .y" were kept; restore protected tokens.
        $css = preg_replace_callback('/___K(\d+)___/', fn ($m) => $keep[$m[1]], trim($css));

        file_put_contents(public_path("assets/css/{$name}.min.css"), $css);
        $this->info(sprintf($name.'.min.css written (%s KB → %s KB)', round(filesize($src) / 1024, 1), round(strlen($css) / 1024, 1)));
    }
})->purpose('Minify the stylesheets');

/* Copies content/ into the database. Existing entries are kept unless --fresh is given. */
Artisan::command('content:import {--fresh : Replace everything in the database with the files}', function () {
    if ($this->option('fresh') && ! $this->confirm('This discards all content edited in /admin. Continue?')) {
        return 1;
    }

    config(['site.content_database' => false]); // read the files, not the database
    Content::flush();
    $count = 0;
    DB::transaction(function () use (&$count) {
        if ($this->option('fresh')) {
            ContentEntry::query()->delete();
        }
        foreach (array_keys(AdminSchema::collections()) as $name) {
            if (! $this->option('fresh') && ContentEntry::where('collection', $name)->exists()) {
                $this->line("{$name}: already imported, kept");

                continue;
            }
            $items = match (true) {
                $name === 'posts' => Content::all('posts')->map(fn ($p) => Arr::except($p, ['html', 'slug', 'reading_time']))->all(),
                $name === 'tech' => collect(Content::list('tech'))->mapWithKeys(fn ($i, $t) => [Str::slug($t) => ['title' => $t, 'items' => $i]])->all(),
                $name === 'service-groups' => collect(Content::list($name))->keyBy('slug')->all(),
                in_array($name, ['faqs', 'team', 'testimonials']) => collect(Content::list($name))->mapWithKeys(fn ($i) => [(string) Str::ulid() => $i])->all(),
                default => Content::list($name),
            };
            $position = 0;
            foreach ($items as $slug => $data) {
                ContentEntry::create(['collection' => $name, 'slug' => $slug, 'position' => $position += 10, 'data' => $data]);
                $count++;
            }
        }
    });
    Cms::flush();
    $this->info("{$count} entries imported.");
})->purpose('Import the files in content/ into the database');

/* Copies enquiries saved in submissions.jsonl into the admin inbox. Safe to run again. */
Artisan::command('enquiries:import', function () {
    $count = 0;
    foreach (preg_split('/\R/', (string) Storage::disk('local')->get('contact/submissions.jsonl')) as $line) {
        $d = json_decode($line, true);
        if (! is_array($d) || empty($d['email']) || empty($d['submitted_at'])) {
            continue;
        }
        $at = Carbon::parse($d['submitted_at'])->setTimezone(config('app.timezone'));
        if (! Enquiry::where('email', $d['email'])->where('created_at', $at->toDateTimeString())->exists()) {
            Enquiry::record(Arr::except($d, 'submitted_at'), $at->toDateTimeString());
            $count++;
        }
    }
    $this->info("{$count} enquiries imported.");
})->purpose('Import saved enquiries into the admin inbox');

/* Creates an admin, or resets the password of an existing one. */
Artisan::command('admin:create {email} {--name=Admin}', function () {
    $password = $this->secret('Password (at least 12 characters)');
    $check = Validator::make(['email' => $this->argument('email'), 'password' => $password], ['email' => 'required|email', 'password' => 'required|string|min:12']);
    if ($check->fails()) {
        $this->error($check->errors()->first());

        return 1;
    }
    User::updateOrCreate(['email' => mb_strtolower($this->argument('email'))], ['name' => $this->option('name'), 'password' => $password]);
    $this->info('Admin saved. Sign in at '.route('login'));
})->purpose('Create an admin or reset a password');
