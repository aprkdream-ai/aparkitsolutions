<?php

/*
| How services are grouped on the home page and /services. 'stage' is the business outcome: Build, Deploy, or Manage.
| 'scope' lists the detailed offerings in each group (shown on /services).
| Hidden or draft services drop out automatically, and a service not listed here is added to the last group.
*/

return [
    [
        'slug' => 'software-development',
        'stage' => 'Build',
        'title' => 'Software development',
        'text' => 'Custom systems shaped around how your business runs.',
        'services' => ['custom-software-development', 'saas-product-development', 'erp-crm-solutions', 'web-application-development', 'mobile-app-development', 'ecommerce-development', 'website-design-development', 'api-development-integration', 'legacy-software-modernization'],
        'scope' => [],
    ],
    [
        'slug' => 'ai-automation',
        'stage' => 'Build',
        'title' => 'AI & automation',
        'text' => 'Take repetitive work out of the day, with people checking what needs judgement.',
        'services' => ['ai-integration-automation'],
        'scope' => ['AI chatbots', 'OpenAI integrations', 'Local LLM integrations', 'Document processing', 'OCR solutions', 'Voice assistants', 'Business process automation', 'n8n workflows', 'Third-party AI integrations'],
    ],
    [
        'slug' => 'server-cloud',
        'stage' => 'Deploy',
        'title' => 'Server & cloud infrastructure',
        'text' => 'Secure, documented servers sized for what you actually run.',
        'services' => ['server-management', 'vps-server-setup', 'server-migration', 'cloud-infrastructure'],
        'scope' => ['Linux VPS configuration', 'Hostinger VPS', 'Plesk management', 'Nginx and Apache', 'Domain and DNS', 'SSL installation', 'Database servers', 'Backup management', 'Security hardening', 'Performance optimisation'],
    ],
    [
        'slug' => 'devops',
        'stage' => 'Deploy',
        'title' => 'DevOps & deployment',
        'text' => 'Applications taken live properly, with releases you can repeat.',
        'services' => ['devops-services', 'laravel-deployment', 'nodejs-deployment', 'python-deployment'],
        'scope' => ['PHP applications', 'React and Next.js', 'Docker and Docker Compose', 'PM2 configuration', 'GitHub-based deployment', 'CI/CD pipelines', 'Staging and production environments', 'Application monitoring'],
    ],
    [
        'slug' => 'support',
        'stage' => 'Manage',
        'title' => 'Maintenance & technical support',
        'text' => 'Keep software dependable and add capacity when you need it.',
        'services' => ['server-maintenance', 'software-maintenance-support', 'cloud-deployment-consulting', 'dedicated-development-teams', 'white-label-development'],
        'scope' => ['Website and application maintenance', 'Server monitoring', 'Security updates', 'Database backups', 'Bug fixing', 'Performance optimisation', 'Technical consulting'],
    ],
];
