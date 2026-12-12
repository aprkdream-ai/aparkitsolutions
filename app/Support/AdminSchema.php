<?php

namespace App\Support;

use App\Models\ContentEntry;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Which content the admin edits, and how. Field: name => [type, label, options...]. Dots in a name address nested data.
 * Types: text, textarea, markdown, lines (one item per line), bool, date, select, refs (checkboxes), image,
 *        keyed (rows with a stable hidden key), rows (repeating columns, which may include 'choice'), pairs (rows saved as [a, b]), map (rows saved as heading => items).
 */
class AdminSchema
{
    public const ICONS = ['code', 'globe', 'layers', 'smartphone', 'grid', 'plug', 'sparkles', 'cart', 'cloud', 'check-circle', 'shield', 'zap', 'users', 'target', 'compass', 'trending', 'message', 'mail', 'phone', 'clock', 'rocket', 'heart', 'graduation', 'truck', 'briefcase', 'refresh', 'eye', 'bulb', 'layout', 'calendar', 'folder', 'building', 'factory', 'database', 'card'];

    /** Pages the menu can link to. */
    public const PAGES = ['services.index' => 'Services', 'solutions' => 'Solutions', 'industries.index' => 'Industries', 'portfolio.index' => 'Portfolio', 'blog.index' => 'Blog', 'about' => 'About', 'contact' => 'Contact', 'project-brief' => 'Project brief', 'server-enquiry' => 'Server enquiry'];

    public static function collections(): array
    {
        $titleText = ['title' => ['text', 'Title'], 'text' => ['textarea', 'Text']];
        $faqs = ['rows', 'FAQs', 'columns' => ['q' => ['text', 'Question'], 'a' => ['textarea', 'Answer']]];
        $services = fn () => Content::all('services')->map(fn ($s) => $s['title'])->all();
        $projects = fn () => Content::all('projects')->map(fn ($p) => $p['title'])->all();
        $industries = fn () => Content::all('industries')->map(fn ($i) => $i['title'])->all();
        $icon = ['select', 'Icon', 'options' => fn () => array_combine(self::ICONS, self::ICONS), 'required' => true];
        $draft = ['bool', 'Draft (hidden from the website)'];

        return [
            'services' => ['label' => 'Services', 'one' => 'service', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'short' => ['text', 'Short name (footer)'],
                'draft' => $draft,
                'enabled' => ['bool', 'Offered (untick to hide everywhere)', 'default' => true],
                'root' => ['bool', 'Short URL (/name instead of /services/name)'],
                'form' => ['select', 'Enquiry button opens', 'options' => ['' => 'Project brief', 'server' => 'Server enquiry']],
                'icon' => $icon,
                'summary' => ['textarea', 'Summary', 'required' => true],
                'meta_title' => ['text', 'SEO title', 'required' => true, 'hint' => 'Best under 40 characters; the company name is added.'],
                'meta_description' => ['textarea', 'SEO description', 'required' => true, 'hint' => 'Best at 120–158 characters.'],
                'intro' => ['lines', 'Introduction (one paragraph per line)'],
                'problems' => ['lines', 'Problems addressed (one per line)'],
                'scope' => ['map', 'Detailed offerings'],
                'packages' => ['rows', 'Plans', 'columns' => ['name' => ['text', 'Name'], 'for' => ['text', 'For whom'], 'items' => ['lines', 'Includes (one per line)']]],
                'packages_note' => ['textarea', 'Note under the plans'],
                'benefits' => ['rows', 'Benefits', 'columns' => $titleText],
                'deliverables' => ['lines', 'Deliverables (one per line)'],
                'tech' => ['lines', 'Technologies (one per line)'],
                'approach' => ['rows', 'Process steps', 'columns' => $titleText],
                'faqs' => $faqs,
                'related' => ['refs', 'Related services', 'options' => $services],
                'work.title' => ['text', 'Related work heading'],
                'work.projects' => ['refs', 'Related work (used when no project is linked to this service)', 'options' => $projects],
            ]],
            'projects' => ['label' => 'Portfolio', 'one' => 'project', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'draft' => $draft,
                'featured' => ['bool', 'Featured'],
                'spotlight' => ['bool', 'Full case study on the home page (first 3; needs challenge, solution, and image)'],
                'category' => ['text', 'Category', 'required' => true, 'suggest' => fn () => Content::all('projects')->pluck('category')->unique()->values()->all()],
                'industry' => ['select', 'Industry', 'options' => fn () => ['' => 'None'] + $industries()],
                'services' => ['refs', 'Services', 'options' => $services],
                'image' => ['image', 'Screenshot (landscape 16:10)'],
                'image_alt' => ['text', 'Image description'],
                'url' => ['url', 'Public website'],
                'client' => ['text', 'Client (only with permission)'],
                'summary' => ['textarea', 'Summary', 'required' => true],
                'overview' => ['textarea', 'Overview', 'required' => true],
                'challenge' => ['textarea', 'Business problem'],
                'solution' => ['textarea', 'Solution'],
                'features' => ['lines', 'Key features (one per line)'],
                'tech' => ['lines', 'Technologies (one per line)'],
                'results' => ['lines', 'Verified results (one per line)'],
            ]],
            'posts' => ['label' => 'Blog', 'one' => 'article', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'draft' => $draft,
                'description' => ['textarea', 'Description', 'required' => true],
                'date' => ['date', 'Publish date', 'required' => true, 'hint' => 'A future date publishes the article on that day.'],
                'updated' => ['date', 'Last updated'],
                'category' => ['text', 'Category', 'required' => true, 'suggest' => fn () => Content::all('posts')->pluck('category')->unique()->values()->all()],
                'tags' => ['lines', 'Tags (one per line)'],
                'services' => ['refs', 'Related services', 'options' => $services],
                'image' => ['image', 'Cover image'],
                'image_alt' => ['text', 'Image description'],
                'body' => ['markdown', 'Article', 'required' => true, 'hint' => 'Markdown: ## heading, **bold**, - list, [text](https://link). HTML is removed.'],
            ]],
            'industries' => ['label' => 'Industries', 'one' => 'industry', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'draft' => $draft,
                'icon' => $icon,
                'summary' => ['textarea', 'Summary', 'required' => true],
                'intro' => ['textarea', 'Introduction', 'required' => true],
                'challenges' => ['lines', 'Common challenges (one per line)'],
                'solutions' => ['refs', 'Services that help', 'options' => $services],
            ]],
            'solutions' => ['label' => 'Solutions', 'one' => 'solution', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'icon' => $icon,
                'problem' => ['textarea', 'The problem', 'required' => true],
                'approach' => ['textarea', 'How we approach it', 'required' => true],
                'services' => ['refs', 'Services', 'options' => $services],
                'projects' => ['refs', 'Projects', 'options' => $projects],
            ]],
            'markets' => ['label' => 'Country pages', 'one' => 'country page', 'keyed' => true, 'fields' => [
                'name' => ['text', 'Country', 'required' => true],
                'in' => ['text', 'Phrase, e.g. "for the UK"', 'required' => true],
                'h1' => ['text', 'Page heading', 'required' => true],
                'lead' => ['textarea', 'Lead text', 'required' => true],
                'meta_title' => ['text', 'SEO title', 'required' => true],
                'meta_description' => ['textarea', 'SEO description', 'required' => true],
                'intro' => ['lines', 'Introduction (one paragraph per line)'],
                'needs' => ['pairs', 'Typical needs'],
                'hours' => ['lines', 'Working hours (line 1: short; line 2: detail)', 'size' => 2],
                'commercial' => ['textarea', 'Quotes and contracts', 'required' => true],
                'services' => ['refs', 'Services', 'options' => $services],
                'projects' => ['refs', 'Projects', 'options' => $projects],
                'faqs' => $faqs,
            ]],
            'service-groups' => ['label' => 'Service groups', 'one' => 'group', 'keyed' => true, 'fields' => [
                'title' => ['text', 'Title', 'required' => true],
                'stage' => ['select', 'Outcome', 'options' => ['Build' => 'Build', 'Deploy' => 'Deploy', 'Manage' => 'Manage'], 'required' => true],
                'text' => ['textarea', 'Text'],
                'services' => ['refs', 'Services', 'options' => $services],
                'scope' => ['lines', 'Also covered (one per line)'],
            ]],
            'faqs' => ['label' => 'Home FAQs', 'one' => 'FAQ', 'title' => 'q', 'fields' => [
                'q' => ['text', 'Question', 'required' => true],
                'a' => ['textarea', 'Answer', 'required' => true],
            ]],
            'team' => ['label' => 'Team', 'one' => 'team member', 'title' => 'name', 'fields' => [
                'name' => ['text', 'Name', 'required' => true],
                'role' => ['text', 'Role', 'required' => true],
                'photo' => ['image', 'Photo (square)'],
            ]],
            'testimonials' => ['label' => 'Testimonials', 'one' => 'testimonial', 'title' => 'name', 'hint' => 'Genuine feedback only, with the client’s permission.', 'fields' => [
                'quote' => ['textarea', 'Quote', 'required' => true],
                'name' => ['text', 'Name', 'required' => true],
                'role' => ['text', 'Role'],
                'company' => ['text', 'Company'],
            ]],
            'tech' => ['label' => 'Tech stack', 'one' => 'technology group', 'fields' => [
                'title' => ['text', 'Group', 'required' => true],
                'items' => ['lines', 'Technologies (one per line)', 'required' => true],
            ]],
        ];
    }

    /** Editable settings: config/site.php key => field. */
    public static function settings(): array
    {
        return [
            'Company' => [
                'name' => ['text', 'Company name', 'required' => true],
                'slogans' => ['lines', 'Slogans (two lines: header and footer, call to action)', 'size' => 2],
                'legal_name' => ['text', 'Legal name (copyright line)', 'required' => true],
            ],
            'Menu' => [
                'nav' => ['rows', 'Main menu and footer links', 'required' => true, 'columns' => ['label' => ['text', 'Menu label'], 'route' => ['choice', 'Page', 'options' => self::PAGES], 'footer' => ['text', 'Footer label (optional)']]],
                'footer_services' => ['refs', 'Services in the footer', 'options' => fn () => Content::all('services')->map(fn ($s) => $s['title'])->all()],
            ],
            'Form options' => [
                'contact.project_types' => ['keyed', 'Project types', 'required' => true, 'columns' => ['label' => ['text', 'Label'], 'service' => ['choice', 'Matching service', 'options' => fn () => ['' => 'None'] + Content::all('services')->map(fn ($s) => $s['title'])->all()]]],
                'contact.budgets' => ['lines', 'Budget options', 'items' => true, 'required' => true],
                'contact.timelines' => ['lines', 'Timeline options', 'items' => true, 'required' => true],
                'contact.server.providers' => ['lines', 'Server providers', 'items' => true, 'required' => true],
                'contact.server.environments' => ['lines', 'Hosting types', 'items' => true, 'required' => true],
                'contact.server.systems' => ['lines', 'Operating systems', 'items' => true, 'required' => true],
                'contact.server.urgency' => ['lines', 'Urgency options', 'items' => true, 'required' => true],
            ],
            'Contact' => [
                'contact.address_parts.street' => ['text', 'Street'],
                'contact.address_parts.locality' => ['text', 'City'],
                'contact.address_parts.region' => ['text', 'State'],
                'contact.address_parts.postal_code' => ['text', 'PIN code'],
                'contact.email' => ['text', 'Public email', 'rules' => ['nullable', 'email']],
                'contact.recipient' => ['text', 'Enquiries are sent to', 'rules' => ['required', 'email']],
                'contact.phone' => ['text', 'Phone', 'rules' => ['nullable', 'regex:/^[0-9+\-\s().]{6,30}$/']],
                'contact.whatsapp' => ['text', 'WhatsApp (digits with country code)', 'rules' => ['nullable', 'digits_between:8,15']],
                'contact.address' => ['text', 'Address'],
                'contact.hours' => ['text', 'Opening hours'],
                'contact.map_embed' => ['url', 'Google Maps embed URL', 'rules' => ['nullable', 'regex:#^https://(www\.google\.com/maps|maps\.google\.com)#']],
                'contact.meeting_url' => ['url', 'Booking page (empty hides "Book a call")'],
            ],
            'Social profiles' => collect(['LinkedIn', 'GitHub', 'X', 'Facebook', 'Instagram', 'YouTube'])->mapWithKeys(fn ($n) => ["social.{$n}" => ['url', $n]])->all(),
            'SEO and tracking' => [
                'seo.default_title' => ['text', 'Home page title', 'rules' => ['required', 'max:70']],
                'seo.default_description' => ['textarea', 'Home page description', 'rules' => ['required', 'max:200']],
                'seo.google_verification' => ['text', 'Google Search Console code'],
                'analytics.ga4' => ['text', 'Google Analytics 4 ID', 'rules' => ['nullable', 'regex:/^G-[A-Z0-9]+$/']],
                'analytics.ads_id' => ['text', 'Google Ads ID', 'rules' => ['nullable', 'regex:/^AW-[0-9]+$/']],
                'analytics.ads_lead_label' => ['text', 'Google Ads lead label', 'rules' => ['nullable', 'regex:/^[\w\-]+$/']],
                'analytics.require_consent' => ['bool', 'Ask before loading Google tags'],
            ],
            'Legal pages' => [
                'legal_reviewed' => ['bool', 'Legal pages are reviewed (allows indexing)'],
                'legal_updated' => ['date', 'Last updated', 'rules' => ['required', 'date']],
                'legal.privacy' => ['markdown', 'Privacy policy (Markdown; clear it to restore the built-in text)'],
                'legal.terms' => ['markdown', 'Terms (Markdown; clear it to restore the built-in text)'],
                'legal.cookies' => ['markdown', 'Cookie policy (Markdown; clear it to restore the built-in text)'],
            ],
        ];
    }

    public const COLLECTION_ICONS = ['services' => 'layers', 'projects' => 'briefcase', 'posts' => 'file', 'industries' => 'factory', 'solutions' => 'bulb', 'markets' => 'globe', 'service-groups' => 'grid', 'faqs' => 'message', 'team' => 'users', 'testimonials' => 'heart', 'tech' => 'code'];

    public static function title(ContentEntry $e): string
    {
        return (string) ($e->data['title'] ?? $e->data[static::find($e->collection)['title'] ?? 'name'] ?? $e->slug);
    }

    public static function pageLabel(string $page): string
    {
        return ['seo' => 'SEO titles', 'common' => 'Header, footer, shared', 'email' => 'Auto-reply email', 'errors' => 'Error pages', 'countries' => 'Country pages'][$page] ?? Str::ucfirst(str_replace('-', ' ', $page));
    }

    public static function textPages(): array
    {
        return collect(require Content::path('texts.php'))->keys()->map(fn ($k) => Str::before($k, '.'))->unique()->values()->all();
    }

    public static function find(string $collection): array
    {
        return static::collections()[$collection] ?? abort(404);
    }

    public static function options(array $field): array
    {
        $o = $field['options'] ?? [];

        return is_callable($o) ? $o() : $o;
    }

    /** Validation rules for a collection's form ("f[...]"). */
    public static function rules(array $fields, string $prefix = 'f.'): array
    {
        $rules = [];
        foreach ($fields as $name => $f) {
            $key = $prefix.str_replace('.', '__', $name);
            $presence = empty($f['required']) ? 'nullable' : 'required';
            $rules[$key] = $f['rules'] ?? match ($f[0]) {
                'text' => [$presence, 'string', 'max:255'],
                'url' => [$presence, 'url:http,https', 'max:1000'],
                'textarea' => [$presence, 'string', 'max:5000'],
                'lines' => array_filter([$presence, 'string', 'max:20000', isset($f['size']) ? fn ($a, $v, $fail) => count(static::toLines($v)) === $f['size'] ?: $fail("Enter exactly {$f['size']} lines.") : null]),
                'markdown' => [$presence, 'string', 'max:200000'],
                'date' => [$presence, 'date_format:Y-m-d'],
                'bool' => ['nullable', 'boolean'],
                'select' => [$presence, 'string', Rule::in(array_keys(static::options($f)))],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=6000,max_height=6000'],
                default => [$presence, 'array', 'max:60'],
            };
            if (in_array($f[0], ['rows', 'pairs', 'map', 'keyed'])) {
                $rules[$key.'.*'] = ['array'];
                $rules[$key.'.*.*'] = ['nullable', 'string', 'max:5000'];
                foreach (static::columns($f) as $c => $col) {
                    if ($col[0] === 'choice') {
                        $rules[$key.'.*.'.$c] = ['nullable', 'string', Rule::in(array_keys(static::options($col)))];
                    }
                }
            } elseif ($f[0] === 'refs') {
                $rules[$key.'.*'] = ['string', Rule::in(array_keys(static::options($f)))];
            }
        }

        return $rules;
    }

    public static function columns(array $field): array
    {
        return match ($field[0]) {
            'pairs' => ['title' => ['text', 'Title'], 'text' => ['textarea', 'Text']],
            'map' => ['title' => ['text', 'Heading'], 'items' => ['lines', 'Items (one per line)']],
            default => $field['columns'],
        };
    }

    /** Stored value → rows for the form. */
    public static function toRows(array $field, mixed $value): array
    {
        $value = is_array($value) ? $value : [];

        return match ($field[0]) {
            'pairs' => array_map(fn ($p) => ['title' => $p[0] ?? '', 'text' => $p[1] ?? ''], array_values($value)),
            'keyed' => collect($value)->map(fn ($r, $k) => ['_key' => $k] + $r)->values()->all(),
            'map' => collect($value)->map(fn ($items, $h) => ['title' => $h, 'items' => $items])->values()->all(),
            default => array_values($value),
        };
    }

    /** Submitted value → stored value. */
    public static function fromInput(array $field, mixed $v): mixed
    {
        return match ($field[0]) {
            'bool' => (bool) $v,
            'lines' => static::toLines($v),
            'refs' => array_values((array) $v),
            'rows', 'pairs', 'map', 'keyed' => static::rowsFromInput($field, (array) $v),
            default => ($v = is_string($v) ? trim(str_replace("\r\n", "\n", $v)) : $v) === '' ? null : $v,
        };
    }

    protected static function rowsFromInput(array $field, array $rows): array
    {
        $cols = static::columns($field);
        $rows = collect($rows)->filter(fn ($r) => collect((array) $r)->contains(fn ($c) => filled($c)))
            ->map(fn ($r) => collect($cols)->map(fn ($c, $k) => static::fromInput($c, $r[$k] ?? null) ?? ($c[0] === 'choice' ? null : ''))->all()
                + ($field[0] === 'keyed' ? ['_key' => Str::slug($r['_key'] ?? '') ?: Str::slug($r['label'] ?? '')] : []))->values();

        return match ($field[0]) {
            'pairs' => $rows->map(fn ($r) => [$r['title'], $r['text']])->all(),
            'keyed' => $rows->filter(fn ($r) => $r['_key'])->mapWithKeys(fn ($r) => [$r['_key'] => Arr::except($r, '_key')])->all(),
            'map' => $rows->mapWithKeys(fn ($r) => [$r['title'] => $r['items']])->all(),
            default => $rows->all(),
        };
    }

    public static function toLines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)), fn ($l) => $l !== ''));
    }
}
