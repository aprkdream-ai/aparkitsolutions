<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\EntryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectBriefController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServerEnquiryController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\AdminArea;
use App\Http\Middleware\PublicPageCache;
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

        // Country pages (content/markets.php)
        Route::get('/software-development-company-{market}', [PageController::class, 'market'])->name('market');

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

// Admin: edits the database content. Returns 404 unless CONTENT_DATABASE=true.
Route::prefix('admin')->middleware(AdminArea::class)->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login');

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [ToolController::class, 'dashboard'])->name('dashboard');
        Route::get('/search', [ToolController::class, 'search'])->name('search');
        Route::get('/media', [ToolController::class, 'media'])->name('media');
        Route::delete('/media', [ToolController::class, 'destroyMedia']);
        Route::post('/preview', [ToolController::class, 'preview'])->name('preview');
        Route::get('/users', [ToolController::class, 'users'])->name('users');
        Route::post('/users', [ToolController::class, 'storeUser']);
        Route::delete('/users/{user}', [ToolController::class, 'destroyUser'])->whereNumber('user')->name('users.destroy');
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries');
        Route::get('/enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->whereNumber('enquiry')->name('enquiries.show');
        Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update'])->whereNumber('enquiry');
        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->whereNumber('enquiry');
        Route::get('/enquiries/{enquiry}/files/{index}', [EnquiryController::class, 'attachment'])->whereNumber(['enquiry', 'index'])->name('enquiries.file');
        Route::get('/password', [AuthController::class, 'password'])->name('password');
        Route::put('/password', [AuthController::class, 'updatePassword']);
        Route::get('/settings', [SettingController::class, 'settings'])->name('settings');
        Route::put('/settings', [SettingController::class, 'updateSettings']);
        Route::get('/texts/{page}', [SettingController::class, 'texts'])->name('texts');
        Route::put('/texts/{page}', [SettingController::class, 'updateTexts']);
        Route::get('/content/{collection}', [EntryController::class, 'index'])->name('entries');
        Route::post('/content/{collection}/reorder', [EntryController::class, 'reorder'])->name('entries.reorder');
        Route::post('/content/{collection}/{entry}/toggle', [EntryController::class, 'toggle'])->whereNumber('entry')->name('entries.toggle');
        Route::post('/content/{collection}/{entry}/duplicate', [EntryController::class, 'duplicate'])->whereNumber('entry')->name('entries.duplicate');
        Route::get('/content/{collection}/create', [EntryController::class, 'create'])->name('entries.create');
        Route::post('/content/{collection}', [EntryController::class, 'store'])->name('entries.store');
        Route::get('/content/{collection}/{entry}', [EntryController::class, 'edit'])->whereNumber('entry')->name('entries.edit');
        Route::put('/content/{collection}/{entry}', [EntryController::class, 'update'])->whereNumber('entry')->name('entries.update');
        Route::delete('/content/{collection}/{entry}', [EntryController::class, 'destroy'])->whereNumber('entry')->name('entries.destroy');
    });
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

// Services with a short URL ('root' => true), e.g. /server-management. Last, so every other page wins.
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, AddQueuedCookiesToResponse::class, EncryptCookies::class])
    ->middleware(PublicPageCache::class)
    ->get('/{slug}', [ServiceController::class, 'landing'])->where('slug', '[a-z0-9]+(-[a-z0-9]+)*')->name('landing');
