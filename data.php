<?php
return [
    // ===== المعلومات الشخصية =====
    'name' => 'Qussai Al-Saffoury',
    'title' => 'Full-Stack & Mobile Developer',
    'tagline' => 'Full-Stack & Mobile Developer',
    'hero_badge' => 'Available for Remote Work',
    'hero_desc' => 'I build production web, mobile, and enterprise applications that solve real business problems.',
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
    'summary' => 'Software Engineer with 6+ years of hands-on experience building production web, mobile, and enterprise applications, combined with 10+ years managing business operations as Founder & General Manager of a paper and cardboard trading company. Designed and developed complete systems from scratch: a full enterprise inventory & accounting system (Java, C#, PHP, SQL, REST API, QR-driven, cutting optimization, multi-currency, Firebase); a custom WordPress e-commerce plugin (Kitronic) powering an Arabic children\'s fashion store with AI chatbot, Telegram Admin Bot, AI image analysis, multi-channel notifications, analytics, and 15+ modules; and an Android remote PC control app (graduation project, AIU 2017). Currently migrating the entire enterprise system to Flutter for cross-platform Android + Windows with modern responsive UI and direct WiFi printing. Combines deep business understanding with full-stack technical execution to deliver scalable, practical software.',
    // ===== المشاريع =====
    'projects' => [

        // ===== Project 1: Tasneem Dreams =====
        // ===== Project 1: Tasneem Dreams =====
        [
            'slug' => 'tasneem-dreams-wordpress-plugin',
            'title' => 'Tasneem Dreams — WordPress E-Commerce Suite (Kitronic Plugin)',
            'short' => 'Full custom WordPress e-commerce platform with AI chatbot, Telegram Admin Bot, AI image analysis, notifications, analytics, and 15+ integrated modules.',
            'description' => 'Designed and developed a complete WordPress e-commerce solution for Tasneem Dreams (children\'s fashion store). Built a custom plugin with AI-powered features, Telegram Admin Bot, multi-channel notifications, analytics dashboard, and more — including the full website design and frontend.',
            'tags' => [
                ['name' => 'WordPress', 'icon' => 'fa-brands fa-wordpress'],
                ['name' => 'PHP', 'icon' => 'fa-brands fa-php'],
                ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js'],
                ['name' => 'WooCommerce', 'icon' => 'fa-solid fa-cart-shopping'],
                ['name' => 'AI', 'icon' => 'fa-solid fa-robot'],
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
            'story' => 'Tasneem Dreams is a children\'s fashion e-commerce store. The challenge was to build a complete, modern Arabic e-commerce experience with enterprise-level features: AI-powered product recommendations, multi-channel notifications, and a full admin dashboard.

The core of the system is a custom WordPress plugin I developed called "Kitronic-WordPress-Tools", which adds a full e-commerce toolkit — AI chatbot (Dreamy) that customers can talk to in Arabic for product search and support, a Telegram Admin Bot that lets the admin add/edit products and send images that AI analyzes to auto-generate product titles, descriptions, and attributes, plus multi-channel notifications (Telegram/WhatsApp/Email/SMS), analytics widgets, loyalty points, referral system, abandoned cart recovery, bundles, campaigns, reservations, supplier management, shipping routes, invoice generation, and PWA support.

I designed the entire website (frontend + RTL Arabic UI) and built the plugin from scratch — making it possible to run the whole store from Telegram with AI assistance.',
            'features' => [
                'Full WordPress website design (RTL Arabic)',
                'Custom WordPress plugin (Kitronic-WordPress-Tools) — 15+ integrated modules',
                'AI chatbot "Dreamy" for product search and customer support (customers can chat in Arabic)',
                'AI-powered product image analysis (upload image → auto-generate product info)',
                'AI product image → auto-create product title, description & attributes',
                'Telegram Admin Bot: admin can chat with a bot to add/edit products remotely',
                'Admin sends a product image on Telegram → AI analyzes it and auto-creates a WooCommerce product',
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

        // ===== Project 2: Inventory & Accounting =====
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
                'assets/projects/saffoury-paper-main.jpg',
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
            'story' => 'SaffouryPaper is a complete business management system built from scratch for Al-Safouri Paper & Cardboard Trading. It replaced manual paper-based operations with a fully digitized workflow — from inventory and accounting to QR-coded actions, cutting optimization, and real-time notifications.

The system runs across three layers: an Android app (Java) used daily by sales reps and warehouse staff, a C# Windows application for desktop operations (invoice printing, QR HID scanner support, reports), and a PHP REST API + SQL database on cPanel that serves as the centralized backend. The API is fully dynamic — it detects available tables and builds requests accordingly.

Every entity (product, invoice, payment, cutting order, etc.) has a unique QR code containing encrypted JSON. Scanning it from either the Android app or the C# Windows app immediately opens the correct action screen (edit, cancel, add product to invoice, etc.).

Key systems include: full inventory and cash-register (daily and general), multi-currency support, profit/loss analytics with a customizable dashboard, cutting-optimization algorithms with a configurable size range (1–10 cm), intelligent size suggestion (closest matching roll + roll cutting proposals), automatic product/invoice generation from cutting orders, parent-child linking (roll → carton bale), Firebase push notifications, role-based permissions (admin, accountant, warehouse, cutter, sales rep, customer), and a customer portal where clients can view their products and account directly.

I am currently migrating the entire system to Flutter — replacing both the Android and Windows apps with a single responsive application for Android and Windows, featuring a modern UI, direct WiFi printing (via Android print manager), custom invoice design, and full parity with the old system. The old C# Windows app will be retired once the Flutter version is complete.',
            'features' => [
                // Core
                'Android app (Java) used daily by staff — inventory, invoices, accounts, cutting, reports',
                'C# Windows app for desktop — invoice printing, QR HID scanner, reports',
                'PHP REST API on cPanel — fully dynamic (auto-detects tables and builds requests)',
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
            'links' => [
                // ['label' => 'GitHub', 'url' => 'https://github.com/kitronic', 'icon' => 'fa-brands fa-github'],
            ],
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
            'items' => 'AI Chatbots, AI Image Analysis, Telegram Bot API, WhatsApp API, Firebase, REST Integrations',
        ],
        [
            'title' => 'Business & Operations',
            'icon' => 'fa-solid fa-chart-line',
            'items' => 'Inventory Management, Accounting Logic, Cutting Optimization, Multi-Currency, Role-Based Permissions, Analytics',
        ],
        [
            'title' => 'Tools',
            'icon' => 'fa-solid fa-toolbox',
            'items' => 'Git, GitHub, VS Code, Visual Studio, Android Studio, cPanel, Composer',
        ],
    ],

    // ===== الخبرات =====
    'experience' => [
        [
            'role' => 'Founder, General Manager & Full-Stack Developer',
            'company' => 'Al-Safouri Paper & Cardboard Trading',
            'location' => 'Syria',
            'start' => '2014',
            'end' => 'Present',
            'bullets' => [
                'Founded and managed daily business operations (sales, accounting, inventory, administration) for 10+ years.',
                'Independently designed and developed a complete enterprise management system (SaffouryPaper) used daily by staff — covering inventory, accounting, invoicing, QR-driven actions, cutting optimization, multi-currency, role-based permissions, and Firebase notifications.',
                'Built the system across 3 layers: Android app (Java), C# Windows app, PHP REST API + SQL database.',
                'Designed and implemented cutting optimization algorithm (configurable 1–10 cm range) with intelligent roll suggestion and parent-child (roll → carton bale) tracking.',
                'Developed a fully dynamic REST API that auto-detects available tables and builds requests accordingly.',
                'Currently migrating the entire system to Flutter for Android + Windows — modern responsive UI, direct WiFi printing, custom invoice design.',
            ],
        ],
        [
            'role' => 'Full-Stack Developer & WordPress Plugin Developer',
            'company' => 'Tasneem Dreams (Freelance)',
            'location' => 'Remote',
            'start' => '2024',
            'end' => 'Present',
            'bullets' => [
                'Designed and developed the complete website for Tasneem Dreams — an Arabic children\'s fashion e-commerce store (WordPress + WooCommerce, RTL design).',
                'Built a custom WordPress plugin called "Kitronic" (15+ integrated modules) — AI chatbot "Dreamy", Telegram Admin Bot, AI image analysis, multi-channel notifications (Telegram/WhatsApp/Email/SMS), analytics dashboard, loyalty points, referral system, abandoned cart recovery, bundles, campaigns, reservations, supplier management, shipping routes, invoices, PWA support, multi-currency.',
                'Implemented Telegram Admin Bot allowing the admin to add/edit products and send product images that AI analyzes to auto-generate product titles, descriptions, and attributes.',
                'Built AI-powered product image analysis system for automatic product creation.',
            ],
        ],
    ],

    // ===== التعليم =====
    'education' => [
        [
            'degree' => 'B.Sc. Software Engineering',
            'school' => 'Arab International University (AIU)',
            'location' => 'Damascus, Syria',
            'start' => '2014',
            'end' => '2018',
        ],
    ],

    // ===== اللغات =====
    'languages' => [
        'Arabic' => 'Native',
        'English' => 'Good (Professional Working Proficiency)',
    ],
];
