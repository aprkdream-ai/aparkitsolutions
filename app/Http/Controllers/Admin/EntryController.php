<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentEntry;
use App\Support\AdminSchema;
use App\Support\Cms;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** List, create, edit, and delete for every collection in AdminSchema. */
class EntryController extends Controller
{
    public function index(string $collection)
    {
        $schema = AdminSchema::find($collection);
        $entries = ContentEntry::where('collection', $collection)->orderBy('position')->orderBy('id')->get();

        return view('admin.index', [
            'collection' => $collection,
            'schema' => $schema,
            'entries' => $collection === 'posts' ? $entries->sortByDesc(fn ($e) => $e->data['date'] ?? '') : $entries,
        ]);
    }

    public function create(string $collection)
    {
        return $this->form($collection, new ContentEntry([
            'data' => collect(AdminSchema::find($collection)['fields'])->map(fn ($f) => $f['default'] ?? null)->undot()->all(),
            'position' => (ContentEntry::where('collection', $collection)->max('position') ?? 0) + 10,
        ]));
    }

    public function edit(string $collection, int $entry)
    {
        return $this->form($collection, $this->entry($collection, $entry));
    }

    public function store(Request $request, string $collection)
    {
        $schema = AdminSchema::find($collection);
        $keyed = ! empty($schema['keyed']);
        if ($keyed) {
            $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('f.title', $request->input('f.name'))))]);
            $request->validate(['slug' => ['required', 'max:120', Rule::unique('content_entries')->where('collection', $collection)]]);
        }

        $entry = new ContentEntry(['collection' => $collection, 'slug' => $keyed ? $request->input('slug') : (string) Str::ulid(), 'data' => []]);
        $this->save($request, $schema, $entry);

        return redirect()->route('admin.entries.edit', [$collection, $entry])->with('saved', 'Created.');
    }

    public function update(Request $request, string $collection, int $entry)
    {
        $this->save($request, AdminSchema::find($collection), $this->entry($collection, $entry));

        return back()->with('saved', 'Saved.');
    }

    /** Publishes or hides an entry from the list. */
    public function toggle(string $collection, int $entry)
    {
        abort_unless(isset(AdminSchema::find($collection)['fields']['draft']), 404);
        $e = $this->entry($collection, $entry);
        $e->update(['data' => array_replace($e->data, ['draft' => empty($e->data['draft'])])]);
        Cms::flush();

        return back()->with('saved', empty($e->data['draft']) ? 'Published.' : 'Moved to drafts.');
    }

    public function duplicate(string $collection, int $entry)
    {
        $schema = AdminSchema::find($collection);
        $copy = $this->entry($collection, $entry)->replicate();
        $titleKey = isset($schema['fields']['title']) ? 'title' : ($schema['title'] ?? 'name');
        $data = $copy->data;
        $data[$titleKey] = $data[$titleKey].' (copy)';
        if (isset($schema['fields']['draft'])) {
            $data['draft'] = true;
        }
        $copy->fill(['data' => $data, 'position' => $copy->position + 1, 'slug' => empty($schema['keyed']) ? (string) Str::ulid() : $copy->slug.'-copy-'.Str::lower(Str::random(4))])->save();
        Cms::flush();

        return redirect()->route('admin.entries.edit', [$collection, $copy])->with('saved', 'Copy created. Edit it below.');
    }

    /** Saves a new order: the ids of the whole collection, first to last. */
    public function reorder(Request $request, string $collection)
    {
        AdminSchema::find($collection);
        $ids = $request->validate(['ids' => ['required', 'array', 'max:2000'], 'ids.*' => ['integer', 'distinct']])['ids'];
        $known = ContentEntry::where('collection', $collection)->pluck('id')->all();
        abort_unless(! array_diff($known, $ids) && ! array_diff($ids, $known), 409, 'The list has changed. Reload the page.');
        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                ContentEntry::whereKey($id)->toBase()->update(['position' => ($i + 1) * 10]);
            }
        });
        Cms::flush();

        return response()->json(['ok' => true]);
    }

    public function destroy(string $collection, int $entry)
    {
        $this->entry($collection, $entry)->delete();
        Cms::flush();

        return redirect()->route('admin.entries', $collection)->with('saved', 'Deleted.');
    }

    protected function entry(string $collection, int $id): ContentEntry
    {
        return ContentEntry::where('collection', $collection)->findOrFail($id);
    }

    protected function form(string $collection, ContentEntry $entry)
    {
        return view('admin.form', ['collection' => $collection, 'schema' => AdminSchema::find($collection), 'entry' => $entry, 'url' => $entry->exists ? $this->publicUrl($collection, $entry) : null]);
    }

    protected function publicUrl(string $collection, ContentEntry $e): ?string
    {
        return match ($collection) {
            'services' => service_url($e->data + ['slug' => $e->slug]),
            'projects' => route('portfolio.show', $e->slug),
            'posts' => route('blog.show', $e->slug),
            'industries' => route('industries.show', $e->slug),
            'markets' => route('market', $e->slug),
            'solutions' => route('solutions').'#'.$e->slug,
            'service-groups' => route('services.index').'#'.$e->slug,
            'team' => route('about'),
            default => route('home'),
        };
    }

    protected function save(Request $request, array $schema, ContentEntry $entry): void
    {
        $names = collect($schema['fields'])->mapWithKeys(fn ($f, $n) => ['f.'.str_replace('.', '__', $n) => mb_strtolower($f[1])])->all();
        $request->validate(AdminSchema::rules($schema['fields']) + ['position' => ['required', 'integer', 'min:0', 'max:100000']], [], $names);

        $data = $entry->data;
        foreach ($schema['fields'] as $name => $field) {
            $input = 'f.'.str_replace('.', '__', $name);
            if ($field[0] === 'image') {
                if ($file = $request->file($input)) {
                    Arr::set($data, $name, $this->storeImage($file, $input));
                } elseif ($request->boolean('remove.'.str_replace('.', '__', $name))) {
                    Arr::set($data, $name, null);
                }

                continue;
            }
            Arr::set($data, $name, AdminSchema::fromInput($field, $request->input($input)));
        }

        if ($entry->collection === 'services' && $data['root'] && $this->reserved($entry->slug)) {
            throw ValidationException::withMessages(['f.root' => "Another page already uses /{$entry->slug}. Turn this option off."]);
        }
        if ($entry->collection === 'projects') {
            $data += ['image' => null, 'client' => null];
            if ($data['spotlight'] && (! $data['image'] || ! $data['challenge'] || ! $data['solution'])) {
                throw ValidationException::withMessages(['f.spotlight' => 'A home page case study needs a screenshot, a business problem, and a solution.']);
            }
        }

        $entry->fill(['data' => $data, 'position' => $request->integer('position')])->save();
        Cms::flush();
    }

    /** True when a fixed route already answers /{slug}. */
    protected function reserved(string $slug): bool
    {
        return collect(Route::getRoutes()->getRoutes())->contains(fn ($r) => explode('/', $r->uri())[0] === $slug)
            || str_starts_with($slug, 'software-development-company-');
    }

    /** Re-encodes an upload as WebP (dropping metadata and anything hidden in it), plus the 640px version used on cards. */
    protected function storeImage(UploadedFile $file, string $input): string
    {
        $source = @imagecreatefromstring($file->getContent());
        if (! $source) {
            throw ValidationException::withMessages([$input => 'This image could not be read. Please try a JPG, PNG, or WebP file.']);
        }
        imagepalettetotruecolor($source);

        $dir = public_path('uploads');
        is_dir($dir) || mkdir($dir, 0755, true);
        $base = Str::slug(Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 60, '')) ?: 'image';
        $path = 'uploads/'.$base.'-'.Str::lower(Str::random(8)).'.webp';
        foreach ([$path => 1280, str_replace('.webp', '-640.webp', $path) => 640] as $target => $width) {
            $image = imagesx($source) > $width ? imagescale($source, $width) : $source;
            imagesavealpha($image, true);
            if (! imagewebp($image, public_path($target), 82)) {
                throw ValidationException::withMessages([$input => 'The image could not be saved on the server.']);
            }
        }

        return $path;
    }
}
