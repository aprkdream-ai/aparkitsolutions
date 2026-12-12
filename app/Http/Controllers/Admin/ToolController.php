<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentEntry;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\AdminSchema;
use App\Support\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/** Dashboard, search, media library, and admin accounts. */
class ToolController extends Controller
{
    public function dashboard()
    {
        $entries = ContentEntry::latest('updated_at')->latest('id')->get();

        return view('admin.dashboard', [
            'empty' => $entries->isEmpty(),
            'counts' => $entries->countBy('collection'),
            'drafts' => $entries->filter(fn ($e) => ! empty($e->data['draft'])),
            'recent' => $entries->filter(fn ($e) => $e->updated_at->gt($e->created_at))->take(6),
            'unread' => Enquiry::whereNull('read_at')->count(),
            'month' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(),
            'enquiries' => Enquiry::latest()->latest('id')->take(5)->get(),
        ]);
    }

    public function search(Request $request)
    {
        $q = trim((string) (is_string($request->query('q')) ? $request->query('q') : ''));
        $has = fn (string $text) => mb_stripos($text, $q) !== false;
        $flat = fn (array $data) => collect($data)->flatten()->filter(fn ($v) => is_string($v));
        $results = collect();

        if (mb_strlen($q) >= 2) {
            $schemas = AdminSchema::collections();
            foreach (ContentEntry::whereIn('collection', array_keys($schemas))->get() as $e) {
                if ($match = $flat($e->data)->first($has)) {
                    $results->push(['type' => $schemas[$e->collection]['label'], 'title' => AdminSchema::title($e), 'text' => $match, 'url' => route('admin.entries.edit', [$e->collection, $e])]);
                }
            }
            foreach (array_keys(require Content::path('texts.php')) as $key) {
                if ($has($text = Content::text($key))) {
                    $page = Str::before($key, '.');
                    $results->push(['type' => 'Page text', 'title' => AdminSchema::pageLabel($page), 'text' => $text, 'url' => route('admin.texts', $page).'#t-'.Str::after($key, '.')]);
                }
            }
        }
        // Titles first
        $results = $results->sortByDesc(fn ($r) => $has($r['title']))->values();

        return view('admin.search', ['q' => $q, 'total' => $results->count(), 'results' => $results->take(60)]);
    }

    /** Uploaded images with the entries that use them. */
    public function media()
    {
        $used = [];
        foreach (ContentEntry::all() as $e) {
            $data = $e->data;
            array_walk_recursive($data, function ($v) use (&$used, $e) {
                if (is_string($v) && str_starts_with($v, 'uploads/')) {
                    $used[$v] = ['title' => AdminSchema::title($e), 'url' => route('admin.entries.edit', [$e->collection, $e])];
                }
            });
        }
        $files = collect(glob(public_path('uploads/*.webp')) ?: [])->reject(fn ($f) => str_ends_with($f, '-640.webp'))
            ->sortByDesc(fn ($f) => filemtime($f))
            ->map(fn ($f) => ['path' => $p = 'uploads/'.basename($f), 'name' => basename($f), 'kb' => (int) ceil(filesize($f) / 1024), 'used' => $used[$p] ?? null])->values();

        return view('admin.media', ['files' => $files]);
    }

    public function destroyMedia(Request $request)
    {
        $name = basename((string) $request->input('name'));
        $path = 'uploads/'.$name;
        abort_unless(preg_match('/^[a-z0-9\-]+\.webp$/', $name) && is_file(public_path($path)), 404);
        if (ContentEntry::where('data', 'like', '%'.$name.'%')->exists()) {
            return back()->withErrors(['name' => 'This image is in use. Remove it from that entry first.']);
        }
        @unlink(public_path($path));
        @unlink(public_path(str_replace('.webp', '-640.webp', $path)));

        return back()->with('saved', 'Image deleted.');
    }

    /** Rendered Markdown for the editor preview, with the same rules as the website. */
    public function preview(Request $request)
    {
        $request->validate(['body' => ['nullable', 'string', 'max:200000']]);

        return response()->json(['html' => Str::markdown((string) $request->input('body'), ['html_input' => 'strip', 'allow_unsafe_links' => false])]);
    }

    public function users()
    {
        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function storeUser(Request $request)
    {
        $request->merge(['email' => mb_strtolower((string) $request->input('email'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(12)],
        ]);
        User::create($data);

        return back()->with('saved', 'Admin added.');
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot remove your own account.']);
        }
        $user->delete();

        return back()->with('saved', 'Admin removed.');
    }
}
