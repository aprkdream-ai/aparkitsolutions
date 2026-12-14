<?php

/*
| Central company information and site settings.
| Leave a value empty to hide the related UI (e.g. no phone => no phone link).
| Never put unverified facts here.
*/

$csv = fn (?string $v) => array_values(array_filter(array_map('trim', explode(',', (string) $v))));

return [

    'name' => env('SITE_NAME', 'APARK IT Solutions'),
    'short_name' => 'APARK',
    'tagline' => 'Your Technology Partner',
    'slogans' => ['Ideas | Technology | Real Impact', 'Build | Solve | Grow Together'],
    'legal_name' => env('SITE_LEGAL_NAME', 'APARK IT Solutions'),

    // Set to a file in public/ (e.g. "assets/img/brand/logo.svg") to use a supplied logo instead of the built-in mark.
    'logo' => env('SITE_LOGO'),

    // Search engine indexing. Defaults to true only in production; staging is always noindex.
    'indexable' => (bool) env('SITE_INDEXABLE', env('APP_ENV') === 'production'),

    // Redirect to the scheme + host of APP_URL (HTTPS and canonical hostname). Enable after SSL is active.
    'force_canonical' => (bool) env('FORCE_CANONICAL_URL', false),

    // Comma-separated proxy IPs, or "*", only when behind a known proxy/CDN (e.g. Cloudflare).
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    // Read content from the database and enable /admin. Off: the files in content/ are used.
    'content_database' => (bool) env('CONTENT_DATABASE', false),

    // Show content marked 'draft' => true (sample entries). Use for local review only.
    'show_drafts' => (bool) env('CONTENT_SHOW_DRAFTS', false),

    // Set true once the business has reviewed the legal pages (removes the notice and allows indexing).
    'legal_reviewed' => (bool) env('LEGAL_REVIEWED', false),
    // Markdown that replaces a built-in legal page (edited in /admin)
    'legal' => ['privacy' => null, 'terms' => null, 'cookies' => null],
    'legal_updated' => env('LEGAL_UPDATED', '2026-10-19'),

    'contact' => [
        'email' => env('CONTACT_EMAIL'),
        'phone' => env('CONTACT_PHONE'),             // display format, e.g. "+1 555 010 0000"
        'whatsapp' => env('CONTACT_WHATSAPP'),       // digits with country code, e.g. 15550100000
        'address' => env('CONTACT_ADDRESS'),         // single line, verified address only
        'map_embed' => env('CONTACT_MAP_EMBED_URL'), // Google Maps "embed" src URL
        'hours' => env('CONTACT_HOURS'),
        'languages' => $csv(env('CONTACT_LANGUAGES', 'English, Hindi')),
        'address_parts' => [
            'street' => env('ADDRESS_STREET'),
            'locality' => env('ADDRESS_LOCALITY'),
            'region' => env('ADDRESS_REGION'),
            'postal_code' => env('ADDRESS_POSTAL_CODE'),
            'country' => env('ADDRESS_COUNTRY'),
            'lat' => env('ADDRESS_LAT'),
            'lng' => env('ADDRESS_LNG'),
        ],
        'recipient' => env('CONTACT_RECIPIENT', env('CONTACT_EMAIL')),
        'store_submissions' => (bool) env('CONTACT_STORE_SUBMISSIONS', true),
        // Optional: every enquiry is also posted as JSON to this https address (n8n, Zapier, CRM). With a secret, X-Signature holds its HMAC-SHA256.
        'crm_webhook' => env('CRM_WEBHOOK_URL'),
        'crm_secret' => env('CRM_WEBHOOK_SECRET'),
        // Send a confirmation email to the person who submitted the form
        'autoreply' => (bool) env('CONTACT_AUTOREPLY', true),
        'budgets' => [
            'Not decided yet',
            'Small project or MVP',
            'Medium project',
            'Large or ongoing engagement',
        ],
        // Project brief (/project-brief). 'service' links a type to its service page for ?service= prefill.
        'project_types' => [
            'custom-software' => ['label' => 'Custom software', 'service' => 'custom-software-development'],
            'erp-crm' => ['label' => 'ERP / CRM', 'service' => 'erp-crm-solutions'],
            'saas' => ['label' => 'SaaS platform', 'service' => 'saas-product-development'],
            'web-application' => ['label' => 'Web application', 'service' => 'web-application-development'],
            'mobile-application' => ['label' => 'Mobile application', 'service' => 'mobile-app-development'],
            'ai-integration' => ['label' => 'AI integration', 'service' => 'ai-integration-automation'],
            'automation' => ['label' => 'Automation & integrations', 'service' => 'api-development-integration'],
            'legacy-modernization' => ['label' => 'Legacy modernization', 'service' => 'legacy-software-modernization'],
            'website-ecommerce' => ['label' => 'Website or e-commerce', 'service' => 'website-design-development'],
            'other' => ['label' => 'Other / not sure', 'service' => null],
        ],
        // Booking page (Google Calendar, Calendly, ...). "Book a call" links stay hidden while empty.
        'meeting_url' => env('CONTACT_MEETING_URL'),
        // Server enquiry form (/server-enquiry)
        'server' => [
            'providers' => ['Hostinger', 'AWS', 'DigitalOcean', 'Other provider', 'No server yet / not sure'],
            'environments' => ['Shared hosting', 'VPS', 'Cloud server', 'Dedicated server', 'Not sure'],
            'systems' => ['Ubuntu / Debian', 'AlmaLinux / Rocky / CentOS', 'Windows Server', 'Not sure'],
            'urgency' => ['Site or application is down', 'Within a few days', 'Within a month', 'Just planning'],
        ],
        'timelines' => [
            'As soon as possible',
            'Within 1–3 months',
            'Within 3–6 months',
            'Flexible / not decided',
        ],
    ],

    // Inline the minified CSS into each page instead of a render-blocking <link> (~7 KB gzipped)
    'inline_css' => (bool) env('INLINE_CSS', true),

    // Google Analytics 4 measurement ID (loaded only when the site is indexable, i.e. production)
    'analytics' => [
        'ga4' => env('GA_MEASUREMENT_ID'),
        // Google Ads tag ("AW-123") and lead conversion label; both empty until a campaign exists.
        'ads_id' => env('GOOGLE_ADS_ID'),
        'ads_lead_label' => env('GOOGLE_ADS_LEAD_LABEL'),
        // Ask before loading any Google tag (needed for UK/EU visitors).
        'require_consent' => (bool) env('ANALYTICS_REQUIRE_CONSENT', true),
    ],

    'social' => array_filter([
        'LinkedIn' => env('SOCIAL_LINKEDIN'),
        'GitHub' => env('SOCIAL_GITHUB'),
        'X' => env('SOCIAL_X'),
        'Facebook' => env('SOCIAL_FACEBOOK'),
        'Instagram' => env('SOCIAL_INSTAGRAM'),
        'YouTube' => env('SOCIAL_YOUTUBE'),
    ]),

    'seo' => [
        'title_separator' => ' | ',
        'default_title' => 'Custom Software Development & VPS Management | APARK',
        'default_description' => 'APARK IT Solutions builds custom software, SaaS, ERP/CRM, and AI automation, deploys it on VPS and cloud servers, and maintains it for growing businesses.',
        'default_image' => 'assets/img/og-default.png',
        'twitter_handle' => env('SEO_TWITTER_HANDLE'),
        'google_verification' => env('SEO_GOOGLE_VERIFICATION'),
        'bing_verification' => env('SEO_BING_VERIFICATION'),
        // Areas served (for Organization schema). Leave empty unless confirmed.
        'area_served' => $csv(env('SEO_AREA_SERVED')),
    ],

    'blog' => [
        'per_page' => (int) env('BLOG_PER_PAGE', 9),
        'authors' => [
            'apark-team' => [
                'name' => 'APARK IT Solutions Team',
                'bio' => 'Engineers and consultants at APARK IT Solutions writing about software delivery, web technology, and practical automation.',
            ],
        ],
    ],

    // Services listed in the footer
    'footer_services' => ['custom-software-development', 'saas-product-development', 'erp-crm-solutions', 'ai-integration-automation', 'server-management', 'devops-services'],

    'nav' => [
        ['label' => 'Services', 'route' => 'services.index', 'footer' => ''],
        ['label' => 'Solutions', 'route' => 'solutions', 'footer' => 'Business Challenges We Solve'],
        ['label' => 'Industries', 'route' => 'industries.index', 'footer' => 'Industries We Serve'],
        ['label' => 'Portfolio', 'route' => 'portfolio.index', 'footer' => 'Our Work'],
        ['label' => 'Insights', 'route' => 'blog.index', 'footer' => 'Articles & Insights'],
        ['label' => 'About', 'route' => 'about', 'footer' => ''],
        ['label' => 'Contact', 'route' => 'contact', 'footer' => ''],
    ],
];
