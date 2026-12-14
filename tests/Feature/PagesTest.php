<?php

namespace Tests\Feature;

use App\Support\Content;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function publicPages(): array
    {
        return [
            ['/'], ['/about'], ['/services'], ['/services/custom-software-development'], ['/blog'],
            ['/blog/website-vs-web-application'], ['/blog/category/web-development'], ['/contact'],
            ['/privacy-policy'], ['/terms-and-conditions'], ['/cookie-policy'], ['/portfolio'], ['/solutions'], ['/project-brief'],
            ['/server-enquiry'], ['/thank-you'], ['/server-management'], ['/white-label-development'], ['/software-development-company-uk'],
        ];
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_render_with_one_h1_and_seo_tags(string $uri): void
    {
        $html = $this->get($uri)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), "Expected exactly one <h1> on {$uri}");
        $this->assertMatchesRegularExpression('/<title>[^<]{10,}<\/title>/', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
    }

    public function test_every_enabled_service_has_a_page_and_unique_title(): void
    {
        $titles = [];
        foreach (Content::services() as $slug => $service) {
            $html = $this->get(service_url($service))->assertOk()->assertSee($service['title'])->getContent();
            preg_match('/<title>(.*?)<\/title>/', $html, $m);
            $titles[] = $m[1];
            $this->assertStringContainsString('"@type":"Service"', $html);
        }
        $this->assertSame(count($titles), count(array_unique($titles)), 'Service titles must be unique');
    }

    public function test_articles_link_to_related_services_and_projects(): void
    {
        $this->get('/blog/practical-api-integration-for-growing-businesses')->assertOk()
            ->assertSee('Related services')
            ->assertSee('href="'.route('services.show', 'api-development-integration').'"', false)
            ->assertSee('Related projects')
            ->assertSee(route('portfolio.show', 'bigul'), false);
    }

    public function test_home_positioning_and_primary_calls_to_action(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Build, Deploy & Manage Your Digital Infrastructure.')
            ->assertSee('Explore Our Services')
            ->assertSee('Have a Business Challenge?')
            ->assertSee('href="'.route('project-brief').'"', false);
    }

    public function test_solutions_link_to_services_and_real_projects(): void
    {
        $this->get('/solutions')->assertOk()
            ->assertSee('id="disconnected-applications"', false)
            ->assertSee('href="'.route('services.show', 'api-development-integration').'"', false)
            ->assertSee('href="'.route('portfolio.show', 'bigul').'"', false);

        foreach (require base_path('content/solutions.php') as $slug => $s) {
            foreach ($s['projects'] as $project) {
                $this->assertNotNull(Content::find('projects', $project), "{$slug}: unknown project {$project}");
            }
        }
    }

    public function test_every_service_appears_in_a_group_exactly_once(): void
    {
        $grouped = Content::serviceGroups()->flatMap(fn ($g) => $g['items']->pluck('slug'));
        $this->assertSame(Content::services()->keys()->sort()->values()->all(), $grouped->sort()->values()->all());
    }

    public function test_root_level_services_redirect_from_the_services_folder(): void
    {
        foreach (Content::services()->where('root', true) as $slug => $service) {
            $this->get("/services/{$slug}")->assertStatus(301)->assertRedirect('/'.$slug);
            $this->get('/sitemap.xml')->assertSee('<loc>'.url($slug).'</loc>', false);
            foreach ($service['related'] as $r) {
                $this->assertNotNull(Content::find('services', $r), "{$slug} relates to unknown service {$r}");
            }
            foreach ($service['work']['projects'] as $p) {
                $this->assertNotNull(Content::find('projects', $p), "{$slug} shows unknown project {$p}");
            }
        }
        foreach (['saas-development' => 'saas-product-development', 'erp-crm-development' => 'erp-crm-solutions', 'ai-development' => 'ai-integration-automation'] as $from => $to) {
            $this->get('/'.$from)->assertStatus(301)->assertRedirect('/services/'.$to);
        }
    }

    public function test_market_pages_are_distinct_and_claim_no_local_office(): void
    {
        $intros = [];
        foreach (Content::list('markets') as $key => $m) {
            $this->get(route('market', $key))->assertOk()->assertSee($m['h1'])->assertSee('"areaServed"', false);
            $this->get('/sitemap.xml')->assertSee(route('market', $key), false);
            $intros[] = $m['intro'][0];
            foreach ($m['services'] as $s) {
                $this->assertNotNull(Content::find('services', $s));
            }
            foreach ($m['projects'] as $p) {
                $this->assertNotNull(Content::find('projects', $p));
            }
        }
        $this->assertSame($intros, array_unique($intros));
        $this->get('/software-development-company-mars')->assertNotFound();
        $this->get('/thank-you')->assertSee('noindex', false);
    }

    public function test_service_pages_link_to_challenges_and_articles(): void
    {
        $this->get('/services/api-development-integration')
            ->assertSee('Challenges this solves')
            ->assertSee(route('solutions').'#disconnected-applications', false)
            ->assertSee('Related articles')
            ->assertSee(route('blog.show', 'practical-api-integration-for-growing-businesses'), false);
    }

    public function test_unknown_content_returns_custom_404(): void
    {
        $this->get('/services/does-not-exist')->assertNotFound()->assertSee('Page not found');
        $this->get('/blog/does-not-exist')->assertNotFound();
        $this->get('/random-page')->assertNotFound();
        $this->get('/blog?page=99')->assertNotFound();
    }

    public function test_portfolio_and_industries_render_real_content(): void
    {
        config(['site.show_drafts' => false]);
        $this->get('/portfolio')->assertOk()->assertSee('Bigul')->assertSee('index, follow', false)->assertSee('data-filter-bar', false);
        $this->get('/portfolio?category=e-commerce')->assertOk()->assertSee('noindex, follow', false);
        $this->get('/portfolio/bigul')->assertOk()->assertSee('https://bigul.co/', false)->assertSee('Key features');
        $this->get('/industries')->assertOk()->assertSee('Healthcare');
        $this->get('/industries/fintech')->assertOk()->assertSee('Projects we have delivered')->assertSee('Reco');
        $this->get('/')->assertSee('Software development projects we have delivered')->assertSee('Qonsistic');
    }

    public function test_no_credentials_or_admin_urls_are_published(): void
    {
        foreach (['/portfolio', '/portfolio/qonsistic', '/portfolio/eventbus', '/portfolio/nexoracrm', '/sitemap.xml'] as $uri) {
            $html = $this->get($uri)->getContent();
            $this->assertStringNotContainsString('123456', $html, $uri);
            $this->assertStringNotContainsString('admin@gmail.com', $html, $uri);
            $this->assertDoesNotMatchRegularExpression('#https?://[^"\s]*/(admin|login|authentication)#', $html, $uri);
        }
    }

    public function test_draft_entries_are_hidden_unless_enabled(): void
    {
        $file = base_path('content/blog/2099-01-01-draft-test.md');
        file_put_contents($file, "---\ntitle: Draft Test Post\ndate: 2026-01-01\ndraft: true\n---\nBody text for the draft.");
        try {
            config(['site.show_drafts' => false]);
            $this->get('/blog/draft-test')->assertNotFound();
            config(['site.show_drafts' => true]);
            $this->get('/blog/draft-test')->assertOk()->assertSee('noindex, follow', false);
        } finally {
            unlink($file);
        }
    }

    public function test_blog_pagination_and_article_schema(): void
    {
        config(['site.blog.per_page' => 2]);
        $this->get('/blog')->assertOk()->assertSee('rel="next"', false);
        $this->get('/blog?page=2')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog?page=2').'"', false);

        $this->get('/blog/website-vs-web-application')
            ->assertOk()
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<table>', false);
    }

    public function test_breadcrumb_schema_on_inner_pages(): void
    {
        $this->get('/services/website-design-development')->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_main_menu_order(): void
    {
        $html = $this->get('/about')->getContent();
        preg_match('#<nav class="nav" id="site-nav".*?</nav>#s', $html, $m);
        preg_match_all('#class="nav-link"[^>]*>([^<]+)</a>#', $m[0], $labels);
        $this->assertSame(['Services', 'Solutions', 'Industries', 'Portfolio', 'Insights', 'About', 'Contact'], array_map('trim', $labels[1]));
        $this->assertMatchesRegularExpression('#href="[^"]*/about"\s+aria-current="page"\s*>About#', $m[0]);
    }

    public function test_redirects(): void
    {
        $this->get('/contact-us')->assertStatus(301)->assertRedirect('/contact');
        $this->get('/about-us')->assertStatus(301);
    }

    public function test_security_headers(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('X-Powered-By');
        $this->assertStringContainsString("script-src 'self'", $this->get('/')->headers->get('Content-Security-Policy'));
    }

    public function test_home_links_to_server_services_and_every_country_page(): void
    {
        $home = $this->get('/')->assertOk();
        foreach (['server-management', 'vps-server-setup', 'laravel-deployment', 'server-migration', 'server-maintenance'] as $slug) {
            $home->assertSee('href="'.url($slug).'"', false);
        }
        foreach (['india', 'usa', 'uk', 'australia', 'uae'] as $market) {
            $home->assertSee('href="'.route('market', $market).'"', false);
        }
        $this->get('/server-management')->assertSee('id="scope"', false);
    }

    public function test_about_separates_founder_experience_from_company_age(): void
    {
        $this->get('/about')->assertOk()->assertSee('11+ years')->assertSee('The year Anil founded APARK IT Solutions')
            ->assertSee('"@type":"Person"', false)->assertSee('anil-prajapati.webp', false);
    }
}
