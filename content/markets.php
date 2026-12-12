<?php

/*
| Country pages: /software-development-company-{key}. Each must hold genuinely market-specific content.
| APARK has one office, in India. Never imply a local office, local clients, or local certifications.
| 'hours' compares with India Standard Time (UTC+5:30).
*/

return [
    'india' => [
        'name' => 'India', 'in' => 'in India',
        'meta_title' => 'Software Development Company in India',
        'meta_description' => 'Software development company based in Madhya Pradesh, India. GST-ready billing, Razorpay and UPI, WhatsApp, Hindi and English support, and VPS management.',
        'h1' => 'Software development company in India for growing businesses',
        'lead' => 'Business software built around Indian realities: GST invoices, UPI collections, WhatsApp-first customers, and teams who work in more than one language.',
        'intro' => [
            'APARK IT Solutions works from Waidhan in Madhya Pradesh and delivers remotely across India. Clients speak directly to the people building the software, in Hindi or English.',
            'Many Indian businesses run on a mix of Tally, Excel, and WhatsApp. That is a sensible place to start. We help when the gaps between them begin to cost orders, payments, or hours of re-entry.',
        ],
        'needs' => [
            ['GST and accounting workflows', 'Invoices, ledgers, vouchers, and GST reports, based on our experience building the Reco accounting platform.'],
            ['UPI and card collections', 'Razorpay payments with order matching, refunds, and webhooks that cope with delayed confirmations.'],
            ['WhatsApp and OTP', 'Login by OTP, order updates, and enquiry capture on the channels customers already use.'],
            ['KYC and personal data', 'Identity and document flows designed with consent, limited access, and India’s data protection law in mind.'],
        ],
        'hours' => ['Same working day', 'Calls in Hindi or English during Indian business hours. On-site visits can be discussed for larger projects.'],
        'commercial' => 'We quote in INR, with milestones linked to working software. Taxes and invoice details are stated in the proposal.',
        'services' => ['custom-software-development', 'erp-crm-solutions', 'mobile-app-development', 'server-management'],
        'projects' => ['reco', 'bigul', 'loan-management-system'],
        'faqs' => [
            ['q' => 'Do you work with clients outside Madhya Pradesh?', 'a' => 'Yes. Most work is done remotely through calls, shared staging links, and WhatsApp or email updates, so your city makes little difference.'],
            ['q' => 'Can you connect software to Tally or Excel?', 'a' => 'Excel import and export is common in our projects. Tally integration depends on your version and the data involved, so we check it during discovery.'],
            ['q' => 'Can you start with a small budget?', 'a' => 'Yes, if the first phase is kept small. We would rather deliver one useful module than a long feature list half finished.'],
        ],
    ],
    'usa' => [
        'name' => 'the USA', 'in' => 'for the USA',
        'meta_title' => 'Software Development Company for USA',
        'meta_description' => 'Offshore software development for US startups and small businesses: SaaS, Laravel, React, and AI builds with planned call times, USD quotes, and code you own.',
        'h1' => 'Offshore software development company for US businesses',
        'lead' => 'SaaS products, internal tools, and automation for US startups and small businesses, with the time difference planned for rather than ignored.',
        'intro' => [
            'We are based in India and say so plainly: there is no US office and no sales layer. You work with the founder and the team who write and deploy the code.',
            'The distance suits work with clear goals and regular written updates. Feedback you send at the end of your day can often be picked up while you are offline.',
        ],
        'needs' => [
            ['SaaS billing', 'Stripe subscriptions, trials, plan changes, and failed-payment handling, with PayPal where customers expect it.'],
            ['State privacy rules', 'Data export, deletion, and opt-out features that help you meet state laws such as the CCPA. Your counsel confirms what applies.'],
            ['Health and payment data', 'HIPAA and PCI DSS affect architecture and hosting. Raise them in the first call: we do not hold certifications, and we will say if a project needs a certified vendor.'],
            ['Accessible interfaces', 'Semantic markup, keyboard use, and contrast are considered from the start, with WCAG as the reference.'],
        ],
        'hours' => ['About 9.5 to 13.5 hours apart', 'India is 9.5 hours ahead of New York in summer and 10.5 in winter; Los Angeles is three hours further. Calls work best in your morning on the East Coast or your evening on the West Coast.'],
        'commercial' => 'We can quote in USD, with fixed milestones or a monthly arrangement. The contract covers IP assignment and confidentiality before work starts.',
        'services' => ['saas-product-development', 'ai-integration-automation', 'white-label-development', 'devops-services'],
        'projects' => ['qonsistic', 'riffora', 'verifyfirst'],
        'faqs' => [
            ['q' => 'Who owns the intellectual property?', 'a' => 'You do, on completion and payment, as written in the contract. Code can live in your GitHub organisation from the first commit.'],
            ['q' => 'How do we meet with a 10-hour difference?', 'a' => 'We fix one or two weekly calls that suit both sides, and use recorded demos and written updates in between.'],
            ['q' => 'Do you have an office in the USA?', 'a' => 'No. Our only office is in India. We prefer to tell you that now than have you discover it later.'],
        ],
    ],
    'uk' => [
        'name' => 'the UK', 'in' => 'for the UK',
        'meta_title' => 'Software Development Company for UK',
        'meta_description' => 'Offshore software development for UK businesses and agencies: UK GDPR-aware builds, VAT-ready billing, white-label delivery, and overlapping working hours.',
        'h1' => 'Software development company for UK businesses and agencies',
        'lead' => 'Bespoke software, white-label delivery, and server support for UK companies, with half a working day of live overlap.',
        'intro' => [
            'UK small businesses and digital agencies often need a dependable technical team without adding permanent staff. We work from India as that team, with your project lead in control.',
            'Our afternoon is your morning. Questions raised at the start of your day can normally be discussed the same day.',
        ],
        'needs' => [
            ['UK GDPR in the design', 'Consent records, retention rules, subject access exports, and role-based access, with data hosted in a UK or EU region if you need it.'],
            ['Data access from India', 'Remote access can count as an international transfer. We can work with anonymised data, and agree suitable contract terms where real data is needed.'],
            ['VAT and digital records', 'VAT-aware invoicing and clean exports for your accounting software. Your accountant confirms Making Tax Digital requirements.'],
            ['Agency overflow', 'White-label Laravel, React, and Node.js work under your brand and NDA.'],
        ],
        'hours' => ['4.5 to 5.5 hours ahead of you', 'The gap is 4.5 hours in British Summer Time and 5.5 in winter, which leaves your morning and early afternoon for live calls.'],
        'commercial' => 'We can quote in GBP. Proposals separate build, hosting, and support so that each can be compared on its own.',
        'services' => ['white-label-development', 'custom-software-development', 'legacy-software-modernization', 'server-maintenance'],
        'projects' => ['aero-erp', 'qonsistic', 'ledgora'],
        'faqs' => [
            ['q' => 'Can our data stay in the UK?', 'a' => 'Yes. We can deploy to a London region or a UK VPS in your own account. We also agree who may access it and from where.'],
            ['q' => 'Will you sign an NDA and a data processing agreement?', 'a' => 'Yes, we are happy to review and sign reasonable agreements before seeing confidential material or personal data.'],
            ['q' => 'Are you a UK-registered company?', 'a' => 'No. APARK IT Solutions is based in India and works remotely.'],
        ],
    ],
    'australia' => [
        'name' => 'Australia', 'in' => 'for Australia',
        'meta_title' => 'Software Development for Australia',
        'meta_description' => 'Remote software development for Australian businesses: job, booking, and ordering systems, GST-aware billing, Sydney-region hosting, and afternoon call overlap.',
        'h1' => 'Software development company for Australian businesses',
        'lead' => 'Operations software, customer portals, and mobile apps for Australian companies, with calls in your afternoon and updates ready the next morning.',
        'intro' => [
            'Australian service businesses often manage jobs, staff, and customers spread over long distances. Software has to work on a phone, tolerate poor coverage, and reduce calls back to the office.',
            'We build and host those systems remotely from India. Your afternoon overlaps with our morning, so there is time to talk every working day.',
        ],
        'needs' => [
            ['Field and mobile teams', 'Mobile apps and offline-first approaches for staff who lose signal between jobs.'],
            ['Local hosting', 'Servers in a Sydney or Melbourne region keep response times low for local users, in an account you own.'],
            ['Australian GST', 'Tax-inclusive pricing, ABN fields, and invoice exports suited to your accounting package.'],
            ['Privacy Act expectations', 'Limited data collection, access logs, and a plan for notifying you promptly if something goes wrong.'],
        ],
        'hours' => ['4.5 to 5.5 hours behind Sydney', 'Between 2 pm and 6 pm in Sydney is a comfortable window for calls. Perth is only 2.5 hours ahead of us.'],
        'commercial' => 'We can quote in AUD, phased so that the first release is small enough to judge us by.',
        'services' => ['mobile-app-development', 'web-application-development', 'erp-crm-solutions', 'cloud-infrastructure'],
        'projects' => ['mitraservices', 'savingsmart', 'reco'],
        'faqs' => [
            ['q' => 'Can you integrate with Xero or MYOB?', 'a' => 'Both provide APIs. We have not published a project using them, so we would confirm the exact data flow during discovery before quoting.'],
            ['q' => 'Where would our application be hosted?', 'a' => 'Usually in an Australian cloud region under your own account. Hosting charges are paid directly to the provider.'],
            ['q' => 'What happens if something breaks during our morning?', 'a' => 'Early morning in Sydney is night in India. If that period is critical, we discuss monitoring and response arrangements before launch instead of assuming cover.'],
        ],
    ],
    'uae' => [
        'name' => 'the UAE', 'in' => 'for the UAE',
        'meta_title' => 'Software Development Company for UAE',
        'meta_description' => 'Software development for UAE businesses: ERP, CRM, trading, and property systems with Arabic-ready interfaces, VAT invoicing, and near full-day overlap.',
        'h1' => 'Software development company for UAE businesses',
        'lead' => 'ERP, CRM, real estate, and trading systems for UAE companies, ready for Arabic and English, with almost the whole working day in common.',
        'intro' => [
            'Businesses in Dubai, Abu Dhabi, and Sharjah often run several entities, currencies, and languages from one office. Off-the-shelf software covers part of that and leaves the rest to spreadsheets.',
            'India is 1.5 hours ahead of the UAE, so working with us remotely feels close to working with a team in the next city.',
        ],
        'needs' => [
            ['Arabic and English', 'Right-to-left layouts and bilingual documents planned from the first screen, because adding them later is expensive. You supply or approve the translations.'],
            ['VAT and e-invoicing', 'VAT-ready invoices and structured data that can connect to an accredited e-invoicing provider. Your tax adviser confirms the requirements.'],
            ['Several companies, one system', 'Separate entities, branches, currencies, and permissions with combined reporting for owners.'],
            ['Property and enquiry management', 'Listings, lead capture, and follow-ups, drawing on real estate websites we have delivered.'],
        ],
        'hours' => ['1.5 hours ahead of you', 'We share nearly the full Monday to Friday working day and can agree on calls that suit your Friday schedule.'],
        'commercial' => 'We can quote in AED or USD, with payment linked to milestones you can see and test.',
        'services' => ['erp-crm-solutions', 'custom-software-development', 'ai-integration-automation', 'vps-server-setup'],
        'projects' => ['estate-nine', 'shrigoda-crm', 'multi-vendor-ecommerce'],
        'faqs' => [
            ['q' => 'Do you have an office in Dubai?', 'a' => 'No. We are based in India and work remotely. Meetings are held by video call.'],
            ['q' => 'Can the system be hosted in the UAE?', 'a' => 'Yes, where a suitable cloud region or local provider is available. We set it up in your account, and the provider bills you directly.'],
            ['q' => 'Do you translate content into Arabic?', 'a' => 'We build the bilingual interface and can place your approved text. We recommend a professional translator for legal and customer-facing wording.'],
        ],
    ],
];
