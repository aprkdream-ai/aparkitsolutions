<?php

namespace Tests\Feature;

use App\Models\ContentEntry;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Models\User;
use App\Support\AdminSchema;
use App\Support\Captcha;
use App\Support\Cms;
use App\Support\Content;
use App\Support\LegalText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cms::flush();
        $this->artisan('content:import')->assertSuccessful();
        $this->assertFalse(ContentEntry::where('collection', 'posts')->get()->contains(fn ($e) => blank($e->data['body'])));
        config(['site.content_database' => true]);
        Cms::flush();
    }

    protected function tearDown(): void
    {
        Cms::flush();
        parent::tearDown();
    }

    protected function admin(): static
    {
        return $this->actingAs(User::create(['name' => 'A', 'email' => 'a@example.org', 'password' => 'a-long-password-1']));
    }

    protected function entry(string $collection, string $slug): ContentEntry
    {
        return ContentEntry::where(compact('collection', 'slug'))->firstOrFail();
    }

    /** The form input that an unchanged edit page would submit. */
    protected function input(ContentEntry $e): array
    {
        return ['f' => $this->fields(AdminSchema::find($e->collection)['fields'], fn ($name) => data_get($e->data, $name)), 'position' => $e->position];
    }

    protected function fields(array $fields, \Closure $value): array
    {
        $f = [];
        foreach ($fields as $name => $field) {
            $v = $value($name);
            $f[str_replace('.', '__', $name)] = match ($field[0]) {
                'lines' => implode("\n", $v ?? []),
                'image' => null,
                'bool' => $v ? '1' : '0',
                'rows', 'pairs', 'map', 'keyed' => array_map(fn ($r) => array_map(fn ($c) => is_array($c) ? implode("\n", $c) : $c, $r), AdminSchema::toRows($field, $v)),
                default => $v,
            };
        }

        return array_filter($f, fn ($x) => $x !== null);
    }

    public function test_admin_is_hidden_without_database_and_needs_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->put('/admin/settings')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        config(['site.content_database' => false]);
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_login_works_and_is_rate_limited(): void
    {
        User::create(['name' => 'A', 'email' => 'a@example.org', 'password' => 'a-long-password-1']);
        $this->post('/admin/login', ['email' => 'A@example.org', 'password' => 'a-long-password-1'])->assertRedirect('/admin');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        foreach (range(1, 4) as $i) {
            $this->post('/admin/login', ['email' => 'a@example.org', 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $this->post('/admin/login', ['email' => 'a@example.org', 'password' => 'wrong'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_public_pages_are_the_same_from_files_and_database(): void
    {
        foreach (['/', '/about', '/services', '/solutions', '/server-maintenance', '/services/erp-crm-solutions', '/portfolio', '/portfolio/bigul', '/industries/fintech', '/software-development-company-uk', '/blog', '/blog/website-vs-web-application', '/sitemap.xml', '/llms.txt'] as $uri) {
            config(['site.content_database' => true]);
            Cms::flush();
            $db = $this->get($uri)->assertOk()->getContent();
            config(['site.content_database' => false]);
            Cms::flush();
            $this->assertSame($this->get($uri)->getContent(), $db, $uri);
        }
    }

    public function test_every_entry_opens_and_saves_without_changing_its_page(): void
    {
        $this->admin();
        foreach (ContentEntry::all() as $e) {
            $this->get(route('admin.entries.edit', [$e->collection, $e]))->assertOk();
        }
        foreach (['services' => 'server-maintenance', 'projects' => 'bigul', 'markets' => 'uk', 'industries' => 'fintech', 'posts' => 'website-vs-web-application'] as $c => $slug) {
            $e = $this->entry($c, $slug);
            $url = ['services' => '/', 'projects' => '/portfolio/', 'markets' => '/software-development-company-', 'industries' => '/industries/', 'posts' => '/blog/'][$c].$slug;
            $before = $this->get($url)->getContent();
            $this->put(route('admin.entries.update', [$c, $e]), $this->input($e))->assertSessionHasNoErrors()->assertSessionHas('saved');
            $this->assertSame($before, $this->get($url)->getContent(), $url);
        }
    }

    public function test_create_edit_hide_and_delete_a_service(): void
    {
        $this->admin();
        $input = $this->input($this->entry('services', 'server-management'));
        $input['f']['title'] = 'Managed <b>Email</b>';
        $input['f']['meta_title'] = 'Managed Email';

        $this->post('/admin/content/services', ['slug' => 'portfolio'] + $input)->assertSessionHasErrors('f.root');
        $this->post('/admin/content/services', ['slug' => 'server-management'] + $input)->assertSessionHasErrors('slug');
        $this->post('/admin/content/services', ['slug' => 'managed-email'] + $input)->assertSessionHasNoErrors();

        $this->get('/managed-email')->assertOk()->assertSee('Managed <b>Email</b>')->assertDontSee('Managed <b>Email</b>', false);
        $this->get('/sitemap.xml')->assertSee('/managed-email', false);

        $e = $this->entry('services', 'managed-email');
        $input['f']['draft'] = '1';
        $this->put(route('admin.entries.update', ['services', $e]), $input)->assertSessionHasNoErrors();
        $this->get('/managed-email')->assertNotFound();

        $this->delete(route('admin.entries.destroy', ['services', $e]))->assertRedirect('/admin/content/services');
        $this->assertNull(Content::find('services', 'managed-email'));
    }

    public function test_settings_and_texts_override_the_defaults_and_can_be_reset(): void
    {
        $this->admin();
        config(['site.contact.recipient' => 'owner@example.test']);
        $f = $this->fields(collect(AdminSchema::settings())->collapse()->all(), fn ($name) => config('site.'.$name) ?? (str_starts_with($name, 'legal.') ? LegalText::builtIn(substr($name, 6)) : null));
        $this->get('/admin/settings')->assertOk()->assertSee('## Information we collect');
        $this->put('/admin/settings', ['f' => $f])->assertSessionHasNoErrors();
        $this->assertSame([], Setting::pluck('key')->all(), 'Saving unchanged settings must not store anything');

        $f['contact__phone'] = '+91 11111 22222';
        $f['contact__budgets'] = "Under 1 lakh\nOver 1 lakh";
        $f['nav'][0]['label'] = 'What we offer';
        $f['contact__project_types'][] = ['_key' => '', 'label' => 'Data dashboard', 'service' => ''];
        $f['legal__terms'] = "## Our terms\n\nPlain words.";
        $this->put('/admin/settings', ['f' => $f])->assertSessionHasNoErrors();
        $this->assertSame('+91 11111 22222', Setting::find('site.contact.phone')->value);
        Cms::applySettings();
        $this->get('/contact')->assertSee('+91 11111 22222')->assertSee('Under 1 lakh')->assertDontSee('Medium project')->assertSee('What we offer');
        $this->get('/project-brief')->assertSee('value="data-dashboard"', false)->assertSee('value="erp-crm"', false);
        $this->get('/terms-and-conditions')->assertSee('<h2>Our terms</h2>', false)->assertDontSee('Governing law');
        $this->put('/admin/settings', ['f' => ['contact__map_embed' => 'https://evil.test'] + $f])->assertSessionHasErrors('f.contact__map_embed');

        $key = array_key_first(array_filter(require Content::path('texts.php'), fn ($v) => $v === 'Build, Deploy & Manage Your Digital Infrastructure.'));
        $short = str_replace('home.', '', $key);
        $this->put('/admin/texts/home', ['t' => [$short => 'A new <i>headline</i>']])->assertSessionHasNoErrors();
        $this->assertSame(1, Setting::where('key', 'like', 'txt.%')->count());
        $this->get('/')->assertSee('A new <i>headline</i>');
        $this->put('/admin/texts/home', ['t' => [$short => '']]);
        $this->get('/')->assertSee('Build, Deploy & Manage Your Digital Infrastructure.');
    }

    public function test_images_are_re_encoded_and_fake_images_rejected(): void
    {
        $this->admin();
        $e = $this->entry('projects', 'verifyfirst');
        $input = $this->input($e);
        file_put_contents($tmp = tempnam(sys_get_temp_dir(), 'up'), '<?php echo 1;');
        $input['f']['image'] = new UploadedFile($tmp, 'x.png', 'image/png', null, true);
        $this->put(route('admin.entries.update', ['projects', $e]), $input)->assertSessionHasErrors('f.image');

        $input['f']['image'] = UploadedFile::fake()->image('My shot.png', 1600, 1000);
        $this->put(route('admin.entries.update', ['projects', $e]), $input)->assertSessionHasNoErrors();
        $path = $e->refresh()->data['image'];
        $this->assertMatchesRegularExpression('#^uploads/my-shot-\w{8}\.webp$#', $path);
        $this->assertSame(1280, getimagesize(public_path($path))[0]);
        $thumb = public_path(str_replace('.webp', '-640.webp', $path));
        $this->assertFileExists($thumb);
        $this->get('/portfolio/verifyfirst')->assertSee($path, false);
        unlink(public_path($path));
        unlink($thumb);
    }

    public function test_enquiries_reach_the_inbox_and_can_be_managed(): void
    {
        Mail::fake();
        Storage::fake('local');
        $c = Captcha::make();
        $this->post('/project-brief', [
            'name' => '=Jane <b>', 'email' => 'jane@example.org', 'project_type' => 'saas', 'challenge' => 'We need a better booking system.', 'consent' => '1',
            'form_token' => Crypt::encryptString((string) (now()->timestamp - 30)), 'captcha' => (string) $c['answer'], 'captcha_token' => $c['token'],
            'attachments' => [UploadedFile::fake()->createWithContent('notes.txt', 'Some plain notes.')],
        ])->assertRedirect('/thank-you');
        $e = Enquiry::sole();
        Storage::disk('local')->assertMissing('contact/submissions.jsonl');

        $this->get("/admin/enquiries/{$e->id}/files/0")->assertRedirect('/admin/login');
        $this->admin()->get('/admin')->assertOk()->assertSee('1 unread');
        $this->get('/admin/enquiries?q=booking')->assertOk()->assertSee('=Jane <b>');
        $this->get("/admin/enquiries/{$e->id}")->assertOk()->assertSee('better booking system');
        $this->assertNotNull($e->refresh()->read_at);
        $this->get("/admin/enquiries/{$e->id}/files/0")->assertOk()->assertDownload('notes.txt');
        $this->get("/admin/enquiries/{$e->id}/files/9")->assertNotFound();
        $this->put("/admin/enquiries/{$e->id}", ['status' => 'won', 'note' => 'Called'])->assertSessionHasNoErrors();
        $this->put("/admin/enquiries/{$e->id}", ['status' => 'nope'])->assertSessionHasErrors('status');
        $this->assertStringContainsString("'=Jane", $this->get('/admin/enquiries/export')->assertOk()->streamedContent());
        $this->delete("/admin/enquiries/{$e->id}")->assertRedirect('/admin/enquiries');
        $this->assertSame([], Storage::disk('local')->files('contact/attachments'));
    }

    public function test_list_actions_reorder_toggle_and_duplicate(): void
    {
        $this->admin();
        foreach (array_keys(AdminSchema::collections()) as $c) {
            $this->get("/admin/content/{$c}")->assertOk();
            $this->get("/admin/content/{$c}/create")->assertOk();
        }
        $ids = ContentEntry::where('collection', 'faqs')->orderBy('position')->pluck('id')->reverse()->values()->all();
        $this->postJson('/admin/content/faqs/reorder', ['ids' => $ids])->assertOk();
        $this->assertSame($ids, ContentEntry::where('collection', 'faqs')->orderBy('position')->pluck('id')->all());
        $this->postJson('/admin/content/faqs/reorder', ['ids' => array_slice($ids, 1)])->assertStatus(409);

        $e = $this->entry('projects', 'bigul');
        $this->post("/admin/content/projects/{$e->id}/toggle")->assertSessionHas('saved');
        $this->get('/portfolio/bigul')->assertNotFound();
        $this->post("/admin/content/projects/{$e->id}/toggle");
        $this->get('/portfolio/bigul')->assertOk();

        $this->post("/admin/content/projects/{$e->id}/duplicate")->assertRedirect();
        $copy = ContentEntry::latest('id')->first();
        $this->assertSame(['Bigul (copy)', true], [$copy->data['title'], $copy->data['draft']]);
    }

    public function test_search_preview_media_and_admin_accounts(): void
    {
        $this->admin();
        $this->get('/admin/search?q=bigul')->assertOk()->assertSee('/admin/content/projects/', false);
        $this->get('/admin/search?q[]=x')->assertOk();
        $this->postJson('/admin/preview', ['body' => "## Hi\n<script>x</script>[a](javascript:x)"])->assertOk()
            ->assertJson(fn ($j) => $j->where('html', fn ($h) => str_contains($h, '<h2>Hi</h2>') && ! str_contains($h, '<script') && ! str_contains($h, 'javascript:')));
        $this->get('/admin/media')->assertOk();
        $this->delete('/admin/media', ['name' => '../index.php'])->assertNotFound();

        $this->post('/admin/users', ['name' => 'B', 'email' => 'b@example.org', 'password' => 'short'])->assertSessionHasErrors('password');
        $this->post('/admin/users', ['name' => 'B', 'email' => 'B@example.org', 'password' => 'another-long-pass'])->assertSessionHasNoErrors();
        $this->delete('/admin/users/'.User::firstWhere('email', 'a@example.org')->id)->assertSessionHasErrors('user');
        $this->delete('/admin/users/'.User::firstWhere('email', 'b@example.org')->id)->assertSessionHasNoErrors();
        $this->assertSame(1, User::count());
        foreach (AdminSchema::textPages() as $p) {
            $this->get("/admin/texts/{$p}")->assertOk();
        }
    }
}
