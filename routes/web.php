<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectBriefController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServerEnquiryController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\PublicPageCache;
use App\Support\Content;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Public pages: no session or cookies (faster, CDN-cacheable). Only the contact form needs a session.
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, AddQueuedCookiesToResponse::class, EncryptCookies::class])
    ->middleware(PublicPageCache::class)
    ->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

        // Services with their own root URL ('root' => true in content/services*.php), e.g. /server-management
        foreach (Content::list('services') as $slug => $service) {
            if (! empty($service['root'])) {
                Route::get('/'.$slug, [ServiceController::class, 'landing'])->defaults('slug', $slug)->name('landing.'.$slug);
            }
        }

        // Country pages (content/markets.php)
        Route::get('/software-development-company-{market}', [PageController::class, 'market'])
            ->whereIn('market', array_keys(Content::list('markets')))->name('market');

        Route::get('/thank-you', [PageController::class, 'thankYou'])->name('thank-you');

        Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

        Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
        Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name('industries.show');

        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/category/{category}', [BlogController::class, 'category'])->name('blog.category');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

        Route::get('/privacy-policy', [PageController::class, 'legal'])->defaults('page', 'privacy')->name('legal.privacy');
        Route::get('/terms-and-conditions', [PageController::class, 'legal'])->defaults('page', 'terms')->name('legal.terms');
        Route::get('/cookie-policy', [PageController::class, 'legal'])->defaults('page', 'cookies')->name('legal.cookies');

        Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
        Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
        Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');
        // Web app manifest. Same URL the previous site used, so installed apps pick up the new icons.
        Route::get('/manifest.json', [SeoController::class, 'manifest'])->name('manifest');
    });

// Contact form and project brief (session + CSRF)
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::get('/contact/captcha', [ContactController::class, 'captcha'])->middleware('throttle:30,1')->name('contact.captcha');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/project-brief', [ProjectBriefController::class, 'show'])->name('project-brief');
Route::post('/project-brief', [ProjectBriefController::class, 'submit'])->middleware('throttle:contact')->name('project-brief.store');
Route::get('/server-enquiry', [ServerEnquiryController::class, 'show'])->name('server-enquiry');
Route::post('/server-enquiry', [ServerEnquiryController::class, 'submit'])->middleware('throttle:contact')->name('server-enquiry.store');

// 301 redirects for changed or common alternate URLs.
Route::permanentRedirect('/contact-us', '/contact');
Route::permanentRedirect('/about-us', '/about');
Route::permanentRedirect('/insights', '/blog');
// Short URLs for services that already have an established page: one page per topic, no duplicates.
Route::permanentRedirect('/saas-development', '/services/saas-product-development');
Route::permanentRedirect('/erp-crm-development', '/services/erp-crm-solutions');
Route::permanentRedirect('/ai-development', '/services/ai-integration-automation');
