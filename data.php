<?php
return [
    // ===== المعلومات الشخصية =====
    'name' => 'Qussai Al-Saffoury',
    'title' => 'Self-Taught Full-Stack & Mobile Developer',
    'tagline' => 'Independent Systems Builder · Full-Stack & Mobile Developer',
    'hero_badge' => 'Open to Remote Roles & Collaboration',
    'hero_desc' => 'Self-taught engineer building production web, mobile, and business systems end-to-end.',
    'typewriter' => ['Java · C# · PHP', 'Flutter · Dart', 'SQL · REST API', 'WordPress · WooCommerce'],

    // ===== الصورة الشخصية =====
    'photo' => 'assets/profile.jpg',

    // ===== معلومات التواصل =====
    'email' => 'info@kitronic.tech',
    'phone' => '+963 933 326 882',
    'whatsapp' => '963933326882',
    'website' => 'https://kitronic.tech',
    'github' => 'https://github.com/kitronic',
    'linkedin' => 'https://www.linkedin.com/in/qussai-al-saffoury-01064b23a/',

    // ===== نبذة =====
    'summary' => 'Self-taught Software Engineer who built and shipped production applications independently out of hands-on practice, alongside managing operations at Saffoury Paper & Cardboard Trading since 2018 (no prior corporate team employment; adaptable to team workflows). Designed and built complete systems from scratch: SaffouryPaper (Java Android, C# Windows, PHP REST API, SQL, encrypted QR workflows, cutting optimization, multi-currency, Firebase, dynamic UI via Reflection); kitronic-tools, a custom WordPress/WooCommerce plugin (15+ modules, extensible class-based frontend/settings/notifications/AI skills, HTTP prompt-based chatbot, Telegram Admin Bot, external AI image-analysis API integration); and Smart Remote (graduation project, AIU 2017). Currently migrating SaffouryPaper to Flutter for Android + Windows with direct WiFi printing.',

    // ===== المشاريع =====
    'projects' => [

        // ===== Project 1: Tasneem Dreams =====
        [
            'slug' => 'tasneem-dreams-wordpress-plugin',
            'title' => 'Tasneem Dreams — WordPress E-Commerce Suite (kitronic-tools)',
            'short' => 'Full custom WordPress e-commerce platform with AI chatbot, Telegram Admin Bot, AI image analysis API integration, notifications, analytics, and 15+ integrated modules.',
            'description' => 'Designed and developed a complete WordPress e-commerce solution for Tasneem Dreams (children\'s fashion store). Built a custom plugin with external AI API integrations, Telegram Admin Bot, multi-channel notifications, analytics dashboard, and more — including the full website design and frontend.',
            'tags' => [
                ['name' => 'WordPress', 'icon' => 'fa-brands fa-wordpress'],
                ['name' => 'PHP', 'icon' => 'fa-brands fa-php'],
                ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js'],
                ['name' => 'WooCommerce', 'icon' => 'fa-solid fa-cart-shopping'],
                ['name' => 'AI API Integration', 'icon' => 'fa-solid fa-robot'],
                ['name' => 'Telegram API', 'icon' => 'fa-brands fa-telegram'],
                ['name' => 'REST API', 'icon' => ''],
            ],
            'cover' => 'assets/projects/tasneem-1.png',
            'gallery' => [
                'assets/projects/tasneem-1.png',
                'assets/projects/tasneem-2.png',
                'assets/projects/tasneem-3.png',
                'assets/projects/tasneem-4.png',
                'assets/projects/tasneem-5.png',
            ],
            'video' => '',
            'story' => 'Tasneem Dreams is a children\'s fashion e-commerce store. The challenge was to build a complete, modern Arabic e-commerce experience with enterprise-level features: AI-powered product workflows, multi-channel notifications, and a full admin dashboard.

The core of the system is a custom WordPress plugin I developed called "kitronic-tools", which adds a full e-commerce toolkit — AI chatbot (Dreamy) built with structured prompts sent over HTTP endpoints for product search and support, a Telegram Admin Bot that lets the admin add/edit products and send images routed to external AI APIs for analysis to auto-generate product titles, descriptions, and attributes, plus multi-channel notifications (Telegram/WhatsApp/Email/SMS), analytics widgets, loyalty points, referral system, abandoned cart recovery, bundles, campaigns, reservations, supplier management, shipping routes, invoice generation, and PWA support.

The plugin uses an extensible class-driven architecture where frontend rendering, settings dashboard tabs, communication channels, notifications, and AI skills are dynamic — adding a new class plugs capabilities in with minimal boilerplate. I designed the entire website (frontend + RTL Arabic UI) and built the plugin from scratch — making it possible to run the whole store from Telegram with AI API assistance.',
            'features' => [
                'Full WordPress website design (RTL Arabic)',
                'Custom WordPress plugin (kitronic-tools) — 15+ integrated modules',
                'Extensible class-based architecture: dynamic frontend, admin settings dashboard, communication channels, notifications, and AI skills',
                'AI chatbot "Dreamy" for product search and customer support (prompt orchestration over HTTP URL endpoints in Arabic)',
                'External AI API integration for product image analysis (upload image → auto-generate product info)',
                'AI image analysis workflow → auto-create product title, description & attributes',
                'Telegram Admin Bot: admin can chat with a bot to add/edit products remotely',
                'Admin sends a product image on Telegram → sent to AI API for analysis and auto-creates a WooCommerce product',
                'Full product creation from Telegram without logging into WordPress',
                'Real-time Telegram notifications to admin (new orders, low stock, etc.)',
                'Multi-channel notifications: Telegram, WhatsApp, Email, SMS',
                'Push notifications via PWA (Progressive Web App)',
                'PWA installable as a mobile app',
                'Analytics dashboard with 15+ widgets (profit, sales, top products, customers)',
                'Abandoned cart recovery system',
                'Loyalty points and referral system',
                'Product bundles and promotional campaigns',
                'Reservations system with expiry management',
                'Supplier management and payment tracking',
                'Shipping routes with fuel calculator',
                'Invoice and receipt generation',
                'Multi-currency support with automatic exchange rate updates',
                'YouTube integration for product videos',
                'Full admin settings framework with dynamic tabs',
            ],
            'links' => [
                ['label' => 'Live Website', 'url' => 'https://tasneemdreams.com/', 'icon' => 'fa-solid fa-globe'],
            ],
        ],

        // ===== Project 2: SaffouryPaper Inventory & Accounting System =====
        [
            'slug' => 'saffoury-paper-inventory-accounting',
            'title' => 'SaffouryPaper — Inventory & Accounting System',
            'short' => 'Enterprise inventory, accounting & QR-driven system for paper/cardboard trading — Android + C# Windows + PHP REST API + Flutter migration in progress.',
            'description' => 'Complete business management system for a paper and cardboard trading company. Built with Android (Java), C# Windows app, PHP REST API, and SQL database. Features full inventory tracking, accounting, QR-code driven actions, cutting optimization, multi-currency support, Firebase notifications, and role-based permissions. Currently migrating to Flutter for cross-platform (Android + Windows) with a modern responsive UI and direct WiFi printing.',
            'tags' => [
                ['name' => 'Java', 'icon' => 'fa-brands fa-java'],
                ['name' => 'C#', 'icon' => ''],
                ['name' => 'PHP', 'icon' => 'fa-brands fa-php'],
                ['name' => 'SQL', 'icon' => ''],
                ['name' => 'REST API', 'icon' => ''],
                ['name' => 'Flutter', 'icon' => 'fa-brands fa-flutter'],
                ['name' => 'Firebase', 'icon' => 'fa-solid fa-fire'],
                ['name' => 'QR Code', 'icon' => 'fa-solid fa-qrcode'],
            ],
            'cover' => 'assets/projects/saffoury-paper-cover.jpg',
            'gallery' => [
                'assets/projects/saffoury-paper-1.jpg',
                'assets/projects/saffoury-paper-2.jpg',
                'assets/projects/saffoury-paper-3.jpg',
                'assets/projects/saffoury-paper-4.jpg',
                'assets/projects/saffoury-paper-5.jpg',
                'assets/projects/saffoury-paper-6.jpg',
                'assets/projects/saffoury-paper-7.jpg',
                'assets/projects/saffoury-paper-as.png',
                'assets/projects/saffoury-paper-inv.png',
                'assets/projects/saffoury-paper-label.png',
            ],
            'video' => '',
            'story' => 'SaffouryPaper is a complete business management system built from scratch for Saffoury Paper & Cardboard Trading. It replaced manual paper-based operations with a fully digitized workflow — from inventory and accounting to QR-coded actions, cutting optimization, and real-time notifications.

The system runs across three layers: an Android app (Java) used daily by sales reps and warehouse staff, a C# Windows application for desktop operations (invoice printing, QR HID scanner support, reports), and a PHP REST API + SQL database on cPanel that serves as the centralized backend. The API is fully dynamic — it detects available tables and builds requests accordingly. Mirroring that dynamic REST design, UI classes and screens are generated dynamically using Reflection to reduce repetitive boilerplate as schemas evolve.

Every entity (product, invoice, payment, cutting order, etc.) has a unique QR code containing encrypted JSON. Scanning it from either the Android app or the C# Windows app immediately opens the correct action screen (edit, cancel, add product to invoice, etc.).

Key systems include: full inventory and cash-register (daily and general), multi-currency support, profit/loss analytics with a customizable dashboard, cutting-optimization algorithms with a configurable size range (1–10 cm), intelligent size suggestion (closest matching roll + roll cutting proposals), automatic product/invoice generation from cutting orders, parent-child linking (roll → carton bale), Firebase push notifications, role-based permissions (admin, accountant, warehouse, cutter, sales rep, customer), and a customer portal where clients can view their products and account directly.

I am currently migrating the entire system to Flutter — replacing both the Android and Windows apps with a single responsive application for Android and Windows, featuring a modern UI, direct WiFi printing (via Android print manager), custom invoice design, and full parity with the old system. The old C# Windows app will be retired once the Flutter version is complete.',
            'features' => [
                // Core
                'Android app (Java) used daily by staff — inventory, invoices, accounts, cutting, reports',
                'C# Windows app for desktop — invoice printing, QR HID scanner, reports',
                'PHP REST API on cPanel — fully dynamic (auto-detects tables and builds requests)',
                'Dynamic UI class/screen generation using Reflection (matching the dynamic REST API approach)',
                'SQL database designed from scratch — full schema',

                // QR system
                'QR Code for every entity (product, invoice, payment, cutting order, etc.) — encrypted JSON content',
                'Scan QR → auto-open correct action screen (edit / cancel / add product / etc.)',
                'Works from both Android and Windows (QR HID scanner support)',

                // Inventory & accounting
                'Full inventory & stock tracking with waste calculation',
                'Cash register: daily + general fund with full history and printing',
                'Multi-currency support',
                'Profit / loss analytics per product, per period, with customizable dashboard',
                'Top-selling products & best-performing items',

                // Cutting system
                'Paper roll cutting optimization (parent → child: roll → carton bale)',
                'Intelligent size suggestion: closest matching roll + roll cutting proposals',
                'Configurable cutting range (1 cm – 10 cm, adjustable input)',
                'Auto-generate products & invoices from cutting orders',

                // Notifications
                'Firebase push notifications for staff and customers',
                'Role-targeted notifications (specific staff with permission + specific customer)',

                // Permissions & roles
                'Role-based permissions: Admin, Accountant, Warehouse, Cutter, Sales Rep, Customer',
                'Admin can edit all permissions per module',

                // Customer portal
                'Customers can view their products and account directly',
                'Customers receive notifications for their orders and payments',

                // Migration
                'In progress: full migration to Flutter — single responsive app for Android + Windows',
                'Modern UI with direct WiFi printing (via Android print manager)',
                'Custom invoice design (fully customizable per user preference)',
                'New Flutter version replaces both old Android and Windows apps',
            ],
            'links' => [],
        ],

        // ===== Project 3: Smart Remote =====
        [
            'slug' => 'smart-remote-remote-pc-control',
            'title' => 'Smart Remote — Remote PC Control',
            'short' => 'Senior graduation project: Android app to fully control a PC remotely (mouse, keyboard, files, media, voice).',
            'description' => 'Senior graduation project (AIU, 2017). An Android application that gives full remote control of a desktop computer over Wi-Fi or the Internet — mouse, keyboard, presentations, media player, file manager, screen sharing, and voice commands.',
            'tags' => [
                ['name' => 'Java', 'icon' => 'fa-brands fa-java'],
                ['name' => 'Android', 'icon' => 'fa-brands fa-android'],
                ['name' => 'C#', 'icon' => ''],
                ['name' => 'TCP/UDP', 'icon' => ''],
            ],
            'cover' => 'assets/projects/smartremote-logo.png',
            'gallery' => [
                'assets/projects/smartremote (1).webp',
                'assets/projects/smartremote (2).webp',
                'assets/projects/smartremote (3).webp',
                'assets/projects/smartremote (4).webp',
                'assets/projects/smartremote (5).webp',
                'assets/projects/smartremote (6).webp',
                'assets/projects/smartremote (7).webp',
            ],
            'video' => 'https://www.youtube.com/embed/s_iuWCZAs00',
            'story' => 'Smart Remote is a Senior Project (Arab International University, 2017) built to solve a real problem: controlling a computer remotely when the user is away from it — for presentations, media playback, file management, or general tasks. The system uses a client/server model: an Android client app connects to a C# server running on the PC over Wi-Fi or the Internet, secured via QR code pairing. The project was developed by a team of 6 students using the Spiral Model, with full documentation, use cases, and system testing.',
            'features' => [
                'Full mouse control (remote cursor)',
                'Full keyboard control including multimedia keys',
                'PowerPoint presentation control',
                'Media player control',
                'File manager: browse, copy, rename, move, open files remotely',
                'Screen sharing with full interaction',
                'View and kill running system processes (Task Manager)',
                'PC power control: shutdown, restart, hibernate',
                'Volume control',
                'Voice command support',
                'QR Code connection for secure pairing',
                'Real-time performance information',
            ],
            'links' => [
                ['label' => 'Demo Video', 'url' => 'https://youtu.be/s_iuWCZAs00', 'icon' => 'fa-solid fa-play'],
            ],
        ],

    ],

    // ===== المهارات =====
    'skills' => [
        [
            'title' => 'Languages',
            'icon' => 'fa-solid fa-code',
            'items' => 'Java, C#, C++, PHP, Dart, JavaScript, SQL, HTML/CSS',
        ],
        [
            'title' => 'Mobile Development',
            'icon' => 'fa-solid fa-mobile-screen',
            'items' => 'Android (Java), Flutter/Dart (in progress), Firebase, Push Notifications',
        ],
        [
            'title' => 'Backend & APIs',
            'icon' => 'fa-solid fa-server',
            'items' => 'REST API, Dynamic API design, Database Design, SQL, JWT Auth, Server-side Architecture',
        ],
        [
            'title' => 'Desktop & Cross-Platform',
            'icon' => 'fa-solid fa-desktop',
            'items' => 'C# Windows Apps, Flutter (Android + Windows), TCP sockets, QR HID scanners, WiFi printing',
        ],
        [
            'title' => 'Web & E-Commerce',
            'icon' => 'fa-solid fa-globe',
            'items' => 'WordPress, WooCommerce, Custom Plugin Development, HTML/CSS, Responsive Design',
        ],
        [
            'title' => 'AI & Integrations',
            'icon' => 'fa-solid fa-robot',
            'items' => 'AI API Integration, Prompt Orchestration, Telegram Bot API, WhatsApp API, Firebase, REST Integrations',
        ],
        [
            'title' => 'Business & Operations',
            'icon' => 'fa-solid fa-chart-line',
            'items' => 'Inventory Management, Accounting Logic, Cutting Optimization, Multi-Currency, RBAC, Analytics',
        ],
        [
            'title' => 'Tools',
            'icon' => 'fa-solid fa-toolbox',
            'items' => 'Git, GitHub, VS Code, Visual Studio, Android Studio, cPanel, Composer',
        ],
    ],

    // ===== الخبرات (تُعرض في CV — مسار مستقل/عصامي) =====
    'experience' => [
        [
            'role' => 'Independent Systems Builder & Operations Manager (Solo)',
            'company' => 'Saffoury Paper & Cardboard Trading',
            'location' => 'Syria',
            'start' => '2018',
            'end' => 'Present',
            'bullets' => [
                'Self-taught solo execution: managed daily operations (sales, accounting, inventory, administration) while independently building software out of personal interest and real business needs.',
                'Designed and built SaffouryPaper from scratch (Java Android, C# Windows, PHP REST API, SQL) — inventory, accounting, invoicing, encrypted QR actions, cutting optimization, multi-currency, RBAC, and Firebase notifications.',
                'Built a dynamic REST API (auto-detecting tables) paired with Reflection-based dynamic UI class/screen generation.',
                'Implemented cutting optimization (1–10 cm configurable range) with roll-to-bale tracking; migrating clients to Flutter for Android + Windows with direct WiFi printing.',
            ],
        ],
        [
            'role' => 'Independent WordPress & Plugin Builder (Self-Directed)',
            'company' => 'Tasneem Dreams',
            'location' => 'Remote',
            'start' => '2026',
            'end' => 'Present',
            'bullets' => [
                'Built the RTL Arabic WordPress/WooCommerce storefront and the custom kitronic-tools plugin (15+ modules) independently.',
                'Implemented an extensible class-based architecture for dynamic frontend, settings dashboard, communication channels, notifications, and AI skills.',
                'Integrated external AI APIs for HTTP prompt-based chatbot orchestration ("Dreamy") and Telegram Admin Bot image analysis to auto-generate product drafts.',
            ],
        ],
    ],

    // ===== التعليم =====
    'education' => [
        [
            'degree' => 'B.Sc. Software Engineering',
            'school' => 'Arab International University (AIU)',
            'location' => 'Damascus, Syria',
            'start' => '2010',
            'end' => '2018',
        ],
    ],

    // ===== اللغات =====
    'languages' => [
        'Arabic' => 'Native',
        'English' => 'Good (Professional Working Proficiency)',
    ],
];