<?php

/*
 * Fields shown in Admin → Home Page Content: key => [label, type, default].
 * Types: text, textarea, lines (one entry per line), bool.
 * Defaults only apply until an admin saves a value.
 */
return [
    'content' => [
        'Search engines' => [
            'seo_title' => ['Page title', 'text', 'CLEARKAMO | Bridging strategy and execution for measurable results'],
            'seo_description' => ['Page description', 'textarea', 'CLEARKAMO is a strategy performance firm that partners with governments, development banks, corporates and NGOs to close the gap between strategic intent and execution.'],
        ],
        'Header & hero' => [
            'brand_tagline' => ['Text beside the logo', 'text', 'Strategy & Performance Advisory'],
            'cta_label' => ['Header and footer button', 'text', 'Book a Call'],
            'hero_phrases' => ['Phrases above the headline', 'lines', "Results for a better world\nUptake Engineering\nFrom insight to impact"],
            'hero_title' => ['Headline', 'text', 'Bridging strategy and execution for'],
            'hero_highlight' => ['Headline, highlighted ending', 'text', 'measurable results'],
            'hero_text' => ['Introduction', 'textarea', 'Strategies are often technically sound and funded, yet stall in delivery. CLEARKAMO is a strategy performance firm that strengthens how policy, systems, and delivery capacity convert into adoption, follow-through, and sustained results across East Africa.'],
            'hero_primary' => ['Main button', 'text', 'Book an Advisory Call'],
            'hero_secondary' => ['Second button', 'text', 'Explore Highlighted Projects'],
            'partners_title' => ['Partner line heading', 'text', 'Trusted Delivery Partner for Governments, Development Banks & Multilateral Programs'],
            'partners' => ['Partner names', 'lines', "Ministry of Health Tanzania\nWorld Bank\nUK FCDO\nUSAID & Tetra Tech\nUNICEF\nNyumba ni Choo\nShahidi wa Maji"],
        ],
        'Who we are' => [
            'who_title' => ['Menu and section title', 'text', 'Who we are'],
            'who_eyebrow' => ['Small heading', 'text', 'Institutional Foundation'],
            'who_text' => ['Main statement', 'textarea', 'CLEARKAMO is a strategy performance firm that partners with governments, international development banks and organisations, corporates and NGOs to close the gap between strategic intent and execution. We strengthen how policy, systems and delivery capacity converts into adoption, follow-through and results.'],
            'who_scope_title' => ['Scope heading', 'text', 'Scope of Impact'],
            'who_scope' => ['Scope text', 'textarea', 'Our work spans health, water, sanitation, climate adaptation, agriculture, governance, and financial inclusion — from national policy architecture to everyday household decisions.'],
            'story_title' => ['Video heading', 'text', 'Watch our story'],
            'show_story' => ['Show the video (YouTube link is in Who We Are)', 'bool', '1'],
            'approach_title' => ['Who We Are page: approach heading', 'text', 'A Disciplined, Results-Focused Approach'],
            'approach_text' => ['Who We Are page: approach text', 'textarea', 'Our delivery model is intentionally high-level in public communication. We focus on outcomes, accountability, and sustained value while tailoring execution to each client context.'],
            'approach_items' => ['Who We Are page: approach points (Title | Text)', 'lines', "Context-Aligned Execution | Every engagement is adapted to client priorities, operating environment, and implementation realities.\nOutcome and Accountability Focus | We prioritize clear targets, measurable progress, and responsible stewardship of resources.\nContinuous Improvement | We refine delivery as programs evolve to maintain quality, reduce risk, and protect long-term impact."],
        ],
        'Services' => [
            'services_title' => ['Menu and section title', 'text', 'Our Services'],
            'services_eyebrow' => ['Small heading', 'text', 'Advisory Capabilities'],
            'services_sub' => ['Line under the title', 'text', 'From Insight to Impact'],
            'challenge_title' => ['Challenge heading', 'text', 'The Real-World Delivery Challenge'],
            'challenge_text' => ['Challenge text', 'textarea', 'Strategies are often technically sound and funded, yet underperform in delivery. Organisations can control inputs and outputs far more easily than outcomes — and outcomes and results are controlled by the choices and daily actions of final customers and end-users, frontline teams, suppliers, regulators and many others.'],
            'challenge_lead' => ['Second paragraph, bold opening', 'textarea', 'CLEARKAMO was formed to solve this challenge and improve outcomes and results over time.'],
            'challenge_more' => ['Second paragraph, rest', 'textarea', 'Building on the foundation of Project CLEAR, we help to deliver execution performance — strengthening the decisions and systems that determine results under real-world conditions.'],
        ],
        'Projects' => [
            'projects_title' => ['Menu and section title', 'text', 'Projects'],
            'projects_eyebrow' => ['Small heading', 'text', 'Proven Track Record'],
            'projects_text' => ['Introduction', 'textarea', 'Verified national campaigns, behavioral initiatives, and embedded advisory across health, WASH, and governance.'],
            'project_filters' => ['Filter categories', 'lines', "WASH\nHealth\nEconomic\nEmbedded"],
            'project_cta' => ['Card link', 'text', 'Inquire about this model'],
            'project_note' => ['Small note on each card', 'text', 'Tanzania Delivery'],
        ],
        'Resources' => [
            'resources_title' => ['Menu and section title', 'text', 'Resources'],
            'resources_eyebrow' => ['Small heading', 'text', 'Evidence & Policy Insights'],
            'resources_text' => ['Introduction', 'textarea', 'Downloadable national sanitation handbooks, emergency pandemic blueprints, and peer-reviewed behavioral research notes.'],
            'resources_button' => ['Card button', 'text', 'View & Download Document'],
        ],
        'Partners, testimonials & news' => [
            'show_logos' => ['Show partner logos (from Clients)', 'bool', '1'],
            'logos_title' => ['Logos heading', 'text', 'Our Clients & Partners'],
            'show_testimonials' => ['Show testimonials (from Testimony)', 'bool', '1'],
            'testimonials_title' => ['Testimonials heading', 'text', 'What partners say'],
            'show_gallery' => ['Show photo gallery (from Gallery)', 'bool', '1'],
            'gallery_title' => ['Gallery heading', 'text', 'From the field'],
            'show_news' => ['Show latest news (from News & Updates)', 'bool', '1'],
            'news_title' => ['News heading', 'text', 'News & Updates'],
        ],
        'Contacts & forms' => [
            'contacts_title' => ['Menu and section title', 'text', 'Contacts'],
            'contacts_eyebrow' => ['Small heading', 'text', 'Direct Engagement'],
            'contacts_text' => ['Introduction', 'textarea', 'Connect with our advisory leadership in Dar es Salaam for program scoping, technical assistance, or RFP submissions.'],
            'office_title' => ['Office heading', 'text', 'Dar es Salaam Headquarters'],
            'office_button' => ['Office button', 'text', 'Book a Scoping Call Today'],
            'inquiry_title' => ['Inquiry form heading', 'text', 'Submit a Program Inquiry or RFP'],
            'inquiry_text' => ['Inquiry form introduction', 'textarea', 'Our partners review and respond to institutional inquiries within 24 business hours.'],
            'inquiry_note' => ['Inquiry form note', 'text', 'Confidentiality guaranteed. Direct oversight by Dar es Salaam leadership.'],
            'inquiry_focus' => ['Inquiry focus areas', 'lines', "Water, Sanitation & Hygiene (WASH)\nPublic Health & Pandemic Risk Communication\nClimate Adaptation & Agriculture\nFinancial Inclusion & Governance\nEmbedded Secretariat & Staff Augmentation"],
            'call_title' => ['Call form heading', 'text', 'Book a Strategic Scoping Call'],
            'call_text' => ['Call form introduction', 'text', 'Direct 30-min conversation with ClearKamo partners'],
            'call_note' => ['Call form note', 'text', 'We accommodate East Africa Time (EAT), GMT, and EST timezones.'],
            'call_focus' => ['Call agenda options', 'lines', "WASH System Delivery\nPublic Health Adoption\nStrategy Redesign\nRequest Quotation / ToR"],
            'call_timeframes' => ['Call timeframes', 'lines', "This Week (Urgent)\nNext Week\nWithin 2–3 Weeks"],
            'form_thanks' => ['Message after sending', 'textarea', 'Thank you. Our team in Dar es Salaam will review your request and reply by email.'],
        ],
        'Footer' => [
            'footer_text' => ['Description', 'textarea', 'Strategy performance firm bridging strategic intent and execution across health, water, sanitation, and governance systems in East Africa.'],
            'footer_lines' => ['Small lines', 'lines', "Dar es Salaam, Tanzania\nSince 2011 · Foundation of Project CLEAR"],
            'footer_offerings' => ['Offerings list', 'lines', "Strategic Design\nImplementation Support\nEmbedded Support\nUptake Engineering"],
            'footer_office' => ['Office name', 'text', 'Bahari Beach Kunduchi – Tegeta'],
            'footer_legal' => ['Copyright text (after the year)', 'text', 'CLEARKAMO. All rights reserved. Registered in Tanzania.'],
            'footer_policies' => ['Policy links (Name | Link, link optional)', 'lines', "Privacy Notice\nTerms & Advisory Conditions\nAnti-Corruption & Ethics"],
        ],
    ],
];
