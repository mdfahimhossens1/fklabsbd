<?php
/* Default content (everything here can be edited or deleted from the admin panel) */
function seed_defaults(): void
{
    $now = date('Y-m-d H:i:s');
    $empty = function ($t) { return (int)DB::val("SELECT COUNT(*) FROM $t") === 0; };

    if ($empty('hero_slides')) {
        $s = [
            ['Laravel · Angular · WordPress', "We build *websites & web apps* that grow your business", 'FK Labs BD is a two-founder web studio from Jashore. We design and develop fast, secure and good-looking digital products, from business websites to custom Laravel systems.', 'Start a project', '/contact', 'View packages', '/packages'],
            ['Clear packages, honest pricing', "Pick a plan and *launch in weeks,* not months", 'Transparent website packages with source code, hosting setup and post-launch support included. No hidden charges.', 'See packages', '/packages', 'Talk to us', '/contact'],
            ['Two founders, one team', "Built by developers who *write your code*", 'No middlemen. You work directly with Fahim (full-stack, Laravel) and Kayes (WordPress) from the first call until launch.', 'Meet the team', '/team', 'See our work', '/portfolio'],
        ];
        foreach ($s as $i => $r) DB::insert('hero_slides', ['chip' => $r[0], 'title' => $r[1], 'intro' => $r[2], 'btn1_text' => $r[3], 'btn1_url' => $r[4], 'btn2_text' => $r[5], 'btn2_url' => $r[6], 'image' => '', 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('stats')) {
        $s = [['fa-diagram-project', '40', '+', 'Projects delivered'], ['fa-calendar-check', '3', '+', 'Years building for the web'], ['fa-face-smile', '95', '%', 'Client satisfaction'], ['fa-mobile-screen', '100', '%', 'Mobile-first builds']];
        foreach ($s as $i => $r) DB::insert('stats', ['icon' => $r[0], 'number' => $r[1], 'suffix' => $r[2], 'label' => $r[3], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('services')) {
        $s = [
            ['custom-web-applications', 'Custom Web Applications', 'fa-laptop-code', 'Laravel-powered systems built around your workflow: dashboards, portals, booking, billing and more.',
                "<p>When off-the-shelf software does not fit, we build it for you. Using Laravel, MySQL and modern JavaScript we create secure, fast and easy-to-use web applications that automate your daily work.</p><p>Every system comes with a clean admin panel, role-based access, and clear documentation so your team can run it with confidence.</p>",
                "Laravel MVC architecture\nRole-based admin dashboards\nREST APIs and third-party integrations\nSecure authentication\nOptimised MySQL database\nSource code handed over to you"],
            ['business-websites', 'Business Websites', 'fa-globe', 'Fast, SEO-ready company and portfolio websites that make a strong first impression and bring enquiries.',
                "<p>Your website is your digital shopfront. We design and build responsive business websites that load quickly, look great on every device and are structured for search engines from day one.</p><p>We can start from your Figma or PSD design or create the design with you from scratch.</p>",
                "Custom, responsive design\nFigma / PSD to website\nSEO-friendly structure\nLead-capturing contact forms\nEasy content management\nSpeed and security tuning"],
            ['wordpress-development', 'WordPress Development', 'fab fa-wordpress', 'Custom WordPress themes, theme customisation and plugins that you can manage yourself.',
                "<p>WordPress powers a huge part of the web for a reason. We customise and build themes that match your brand exactly, and set everything up so you can edit content without touching code.</p>",
                "Theme customisation and child themes\nElementor and page-builder layouts\nWooCommerce setup\nSpeed optimisation\nSecurity hardening and backups\nTraining on how to manage your site"],
            ['ecommerce-solutions', 'E-commerce Solutions', 'fa-cart-shopping', 'Online stores with product catalogue, cart, orders and local payment options, ready to sell.',
                "<p>We build online stores that are simple for customers to buy from and simple for you to manage: products, stock, orders, coupons and delivery in one place.</p>",
                "Product and category management\nCart and checkout\nOrder tracking and invoices\nBangladeshi payment gateway integration\nCoupons and offers\nMobile-first shopping experience"],
            ['frontend-development', 'Frontend Development', 'fab fa-angular', 'Modern single-page apps and interfaces in Angular, React and JavaScript, connected to your APIs.',
                "<p>Need a rich, app-like interface? We build modern frontends with Angular and React that talk to your backend APIs and stay fast even with a lot of data.</p>",
                "Angular and React applications\nAPI integration\nReusable component libraries\nTailwind CSS and Bootstrap\nPixel-accurate responsive layouts\nAccessibility and performance"],
            ['maintenance-support', 'Maintenance & Support', 'fa-headset', 'Hosting setup, updates, backups and quick fixes so your website stays online and secure.',
                "<p>Launch day is only the beginning. We keep your website updated, backed-up and secure, and we are a message away when you need a change or something goes wrong.</p>",
                "Domain and hosting setup\nRegular backups\nSoftware and plugin updates\nBug fixes and small changes\nUptime and security checks\nPriority support"],
        ];
        foreach ($s as $i => $r) DB::insert('services', ['slug' => $r[0], 'title' => $r[1], 'icon' => $r[2], 'short' => $r[3], 'body' => $r[4], 'features' => $r[5], 'image' => '', 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('why_us')) {
        $s = [
            ['fa-user-group', 'Talk to the developers', 'No account managers in between. You speak directly with the people building your project.'],
            ['fa-tags', 'Honest, fixed pricing', 'You get a clear quote before we start and we stick to it. No hidden costs.'],
            ['fa-code', 'Clean code you own', 'Well-organised, documented source code that belongs to you, with no lock-in.'],
            ['fa-gauge-high', 'Fast and SEO-ready', 'Lightweight pages, mobile-first layouts and clean markup that search engines love.'],
            ['fa-bolt', 'Quick, regular updates', 'You see progress every few days, so there are no surprises at the end.'],
            ['fa-life-ring', 'Support after launch', 'We stay with you after go-live for fixes, updates and new ideas.'],
        ];
        foreach ($s as $i => $r) DB::insert('why_us', ['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('process_steps')) {
        $s = [
            ['fa-magnifying-glass', 'Discover', 'We listen, study your goals and customers, and agree on scope, timeline and budget.'],
            ['fa-pen-ruler', 'Design', 'We shape structure and visual style, and you review it before any code is written.'],
            ['fa-code', 'Build', 'We develop in short stages so you can see progress and give feedback early.'],
            ['fa-rocket', 'Launch & support', 'We test, deploy and train your team, then stay close for updates and fixes.'],
        ];
        foreach ($s as $i => $r) DB::insert('process_steps', ['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('packages')) {
        $s = [
            ['Websites', 'Starter', '৳9,999', 'one-time', 'For personal brands and small businesses getting online.', "Up to 5 pages\nResponsive design\nContact form + WhatsApp button\nBasic on-page SEO\nDomain & hosting setup help\n1 month free support", '', 0],
            ['Websites', 'Business', '৳24,999', 'one-time', 'For growing companies that need a complete, polished website.', "Up to 10 pages\nCustom design from your brand\nBlog / news section\nSpeed optimisation\nSEO and Google Analytics setup\nSocial media integration\n3 months free support", 'Most popular', 1],
            ['Websites', 'Premium', '৳49,999', 'one-time', 'A fully custom website with its own admin panel.', "Custom PHP / Laravel build\nAdmin panel to edit everything\nUp to 20 pages\nAdvanced animations\nMulti-language ready\nSecurity hardening\n6 months free support", '', 0],
            ['Web Apps', 'App Basic', '৳59,999', 'starting from', 'A focused web application for one core workflow.', "Laravel application\nUser login & roles\nAdmin dashboard with CRUD\nUp to 3 modules\nMySQL database design\nDeployment on your hosting\n2 months free support", '', 0],
            ['Web Apps', 'App Advanced', '৳1,29,999', 'starting from', 'A complete business system with several modules and reports.', "Everything in App Basic\nUp to 8 modules\nReports, charts & exports\nREST API for mobile / third parties\nPayment gateway integration\nDocumentation & training\n4 months free support", 'Best for business', 1],
            ['Web Apps', 'Custom', 'Custom', 'quote', 'Large or unusual projects that need a tailor-made plan.', "Detailed requirement analysis\nDedicated project timeline\nCustom integrations\nScalable architecture\nPriority support\nMonthly maintenance option", '', 0],
        ];
        foreach ($s as $i => $r) DB::insert('packages', ['category' => $r[0], 'name' => $r[1], 'price' => $r[2], 'period' => $r[3], 'tagline' => $r[4], 'features' => $r[5], 'badge' => $r[6], 'featured' => $r[7], 'cta_text' => $r[1] === 'Custom' ? 'Get a quote' : 'Choose ' . $r[1], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('projects')) {
        $s = [
            ['takis-beauty', 'Takis Beauty', 'E-commerce', 'A beauty and cosmetics online store with product catalogue, cart, orders and a full admin panel.', "<p>A custom Laravel e-commerce website for a beauty brand, covering product and category management, shopping cart, order handling and an admin dashboard the owner uses every day.</p>", 'Laravel, MySQL, Bootstrap', 'https://takisbeauty.com.bd', 1],
            ['vromonseba', 'Vromonseba', 'Web App', 'A multi-vendor travel marketplace where vendors list tours and customers book online.', "<p>A travel marketplace with a React frontend and a Laravel API. Vendors manage their own listings while the platform owner controls approvals and bookings.</p>", 'React, Laravel API, MySQL', 'https://vromonseba.com', 1],
            ['ngo-management-system', 'NGO Management System', 'Web App', 'Members, donations, projects and reports for non-profit organisations in one secure dashboard.', "<p>A Laravel based management system designed for NGOs: member records, donations, project tracking and printable reports, with role-based access for staff.</p>", 'Laravel, MySQL, Chart.js', '', 1],
            ['engineer-portfolio-website', 'Engineer Portfolio Website', 'Website', 'A clean personal portfolio for an engineer, with an admin panel to publish projects and blog posts.', "<p>A fast, SEO-friendly portfolio website with an easy admin panel so the owner can add projects and articles without any developer help.</p>", 'HTML, CSS, JavaScript, PHP', 'https://monzurul.info', 0],
            ['educavo-education-website', 'Educavo Education Website', 'WordPress', 'A customised, SEO-optimised WordPress theme for an education brand, tuned for speed.', "<p>Theme customisation, responsive refinements and performance tuning on a WordPress education theme.</p>", 'WordPress, Elementor, ACF', '', 0],
            ['realtime-chat-application', 'Real-Time Chat Application', 'Web App', 'A lightweight real-time chat with AJAX polling, private messages and a simple admin.', "<p>A PHP and AJAX chat application with a MySQL backend, built to show real-time features without heavy infrastructure.</p>", 'PHP, AJAX, MySQL', '', 0],
        ];
        foreach ($s as $i => $r) DB::insert('projects', ['slug' => $r[0], 'title' => $r[1], 'category' => $r[2], 'short' => $r[3], 'body' => $r[4], 'image' => '', 'url' => $r[6], 'tech' => $r[5], 'client' => '', 'year' => '', 'status' => 'Completed', 'featured' => $r[7], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('team')) {
        DB::insert('team', [
            'slug' => 'md-fahim-hossen', 'name' => 'Md. Fahim Hossen', 'role' => 'Co-Founder · Full Stack Web Developer',
            'short' => 'Laravel, Angular and WordPress developer with 3+ years of experience and 40+ delivered projects.',
            'bio' => "I am a full-stack web developer focused on Laravel, Angular and WordPress. I taught myself development through real, project-based work and have spent more than three years turning business ideas into fast, secure and good-looking web products.\n\nAt FK Labs BD I lead the backend and custom application side: Laravel MVC applications, REST APIs, authentication, MySQL design and admin dashboards, along with Angular and React frontends. I currently work as a PHP Laravel Developer at UY Lab IT, and I freelance with a 95% client satisfaction rate.\n\nOutside work I am studying Economics at National University, and my long-term dream is to grow FK Labs BD into a company that businesses across Bangladesh and the world trust.",
            'photo' => '',
            'skills' => "Laravel|92\nPHP|90\nMySQL|88\nJavaScript (ES6+)|86\nAngular & TypeScript|80\nWordPress|85\nReact.js|75\nTailwind CSS / Bootstrap|88",
            'experience' => "2025 – Present|PHP Laravel Developer|UY Lab IT|Building Laravel MVC applications, RESTful APIs, authentication systems and MySQL databases in Agile teams using Git.\n2023 – 2024|Web Developer (Angular)|SoftLab IT Center|Developed WordPress and Angular websites, customised themes, integrated APIs and improved SEO and responsiveness.\n2022 – 2023|Web Designer & WordPress Developer|UY Lab IT|Built responsive sites from Figma/PSD designs, customised WordPress themes and optimised speed, SEO and accessibility.",
            'education' => "2024 – Present|B.A. (Honours) in Economics|National University, Bangladesh\n2022 – 2023|Higher Secondary Certificate (HSC)|Ideal College, Jashore",
            'achievements' => "40+ projects delivered\n95% client satisfaction on freelance work\nTop performer in the Laravel course at UY Lab IT (2024)",
            'email' => 'mdfahimhossen.dev@gmail.com', 'phone' => '+8801622383939', 'location' => 'Jashore, Bangladesh',
            'facebook' => '', 'linkedin' => '', 'github' => 'https://github.com/mdfahimhossens1', 'website' => 'https://fahimhweb.vercel.app',
            'sort_order' => 1, 'active' => 1,
        ]);
        DB::insert('team', [
            'slug' => 'kayes-mahmud', 'name' => 'Kayes Mahmud', 'role' => 'Co-Founder · WordPress Developer',
            'short' => 'WordPress developer specialising in theme customisation and easy-to-manage business websites.',
            'bio' => "I am a WordPress developer who loves turning designs into fast, flexible and easy-to-manage websites. My focus is WordPress theme customisation: taking a theme or a design and shaping it so it matches your brand perfectly while staying simple for you to edit.\n\nAt FK Labs BD I look after our WordPress and website projects, from layout and theme work to speed, responsiveness and the small details that make a site feel professional.",
            'photo' => '',
            'skills' => "WordPress Development|90\nTheme Customisation|90\nResponsive Design|85\nWebsite Speed Optimisation|80",
            'experience' => '', 'education' => '', 'achievements' => '',
            'email' => '', 'phone' => '', 'location' => 'Bangladesh', 'facebook' => '', 'linkedin' => '', 'github' => '', 'website' => '',
            'sort_order' => 2, 'active' => 1,
        ]);
    }

    if ($empty('tech')) {
        $s = [['Laravel', 'fab fa-laravel'], ['PHP', 'fab fa-php'], ['MySQL', 'fas fa-database'], ['Angular', 'fab fa-angular'], ['React', 'fab fa-react'], ['WordPress', 'fab fa-wordpress'], ['JavaScript', 'fab fa-js'], ['HTML5', 'fab fa-html5'], ['CSS3', 'fab fa-css3-alt'], ['Bootstrap', 'fab fa-bootstrap'], ['Git', 'fab fa-git-alt'], ['Figma', 'fab fa-figma']];
        foreach ($s as $i => $r) DB::insert('tech', ['name' => $r[0], 'icon' => $r[1], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('faqs')) {
        $s = [
            ['How long does a website take?', 'A typical business website takes 1 to 3 weeks after we receive your content. Web applications take longer depending on the number of modules, and we give you a clear timeline before starting.'],
            ['What do you need from me to get started?', 'Just your idea and, if you have them, your logo, brand colours, text and images. If you do not, we can help you plan the content and find suitable images.'],
            ['How does payment work?', 'We usually take an advance to start, a milestone payment during development and the final payment before launch. Exact terms are written in the quote so everyone is clear.'],
            ['Will I be able to edit the website myself?', 'Yes. Every project comes with an easy admin panel or WordPress dashboard, and we show you how to update text, images and pages yourself.'],
            ['Do you provide hosting and a domain?', 'We help you choose and set up reliable hosting and a domain in your own name. You stay the owner of everything.'],
            ['Do you offer support after the website is live?', 'Yes. Every package includes free support for a few months. After that you can continue with a low-cost monthly maintenance plan or ask us only when you need something.'],
        ];
        foreach ($s as $i => $r) DB::insert('faqs', ['question' => $r[0], 'answer' => $r[1], 'sort_order' => $i + 1, 'active' => 1]);
    }

    if ($empty('posts')) {
        $s = [
            ['how-to-choose-the-right-technology-for-your-business-website', 'How to choose the right technology for your business website', 'Web', 'A simple guide to choosing between WordPress, a custom PHP/Laravel build and a website builder.',
                "<p>Choosing the technology is one of the first decisions for a new website, and the right answer depends on what you need today and where you want to be in two years.</p><h3>WordPress</h3><p>Great for business sites, blogs and online shops that need frequent content updates. It has thousands of themes and plugins, and non-technical people can manage it easily.</p><h3>Custom Laravel or PHP</h3><p>The best choice when you need special features: customer portals, booking, billing, dashboards or integrations. It costs more at the start but fits your process exactly and scales well.</p><h3>Website builders</h3><p>Quick and cheap for a very simple page, but you are limited in design, speed and ownership.</p><p>If you are not sure, tell us about your goals and we will recommend the simplest option that will not hold you back later.</p>"],
            ['why-a-fast-website-brings-more-customers', 'Why a fast website brings you more customers', 'Performance', 'Slow pages lose visitors before they read a word. Here is what makes a site fast and what it is worth to your business.',
                "<p>Visitors decide within seconds whether to stay. When a page takes too long to load on a mobile connection, many of them simply leave.</p><h3>What slows websites down</h3><p>Oversized images, too many plugins, cheap hosting and heavy scripts are the usual causes.</p><h3>What we do about it</h3><p>We compress and properly size images, keep code light, use caching and choose hosting that matches your traffic. The result is a site that feels instant, ranks better on Google and converts more visitors into enquiries.</p>"],
            ['wordpress-or-laravel-which-one-should-you-pick', 'WordPress or Laravel: which one should you pick?', 'Development', 'Both are excellent. The difference is what you are building. Here is how we decide with our clients.',
                "<p>WordPress and Laravel solve different problems, so comparing them directly can be misleading.</p><p><strong>Pick WordPress</strong> if your site is mostly pages, a blog or a standard online shop and you want to manage content yourself with ready-made plugins.</p><p><strong>Pick Laravel</strong> if you are building a system with its own logic, such as a marketplace, a school or NGO management tool, or a customer portal.</p><p>Many businesses use both: a WordPress marketing site and a Laravel application for their internal or customer-facing system.</p>"],
        ];
        foreach ($s as $i => $r) DB::insert('posts', ['slug' => $r[0], 'title' => $r[1], 'category' => $r[2], 'excerpt' => $r[3], 'body' => $r[4], 'image' => '', 'author' => 'FK Labs BD', 'status' => 'published', 'published_at' => date('Y-m-d H:i:s', strtotime("-" . (($i * 7) + 1) . ' days')), 'sort_order' => 0, 'active' => 1]);
    }

    if ($empty('pages')) {
        DB::insert('pages', ['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'body' => "<p>We respect your privacy. This page explains what information we collect through this website and how we use it.</p><h3>Information we collect</h3><p>When you send a contact form or create an account we collect the details you enter, such as your name, email address, phone number and message. We also use standard server logs and analytics to understand how the site is used.</p><h3>How we use it</h3><p>We use your information only to reply to your enquiry, provide the services you request and improve this website. We never sell your personal data.</p><h3>Your choices</h3><p>You can ask us to update or delete your information at any time by contacting us.</p>", 'sort_order' => 1, 'active' => 1]);
        DB::insert('pages', ['slug' => 'terms', 'title' => 'Terms & Conditions', 'body' => "<p>By using this website and our services you agree to the terms below. Project-specific terms, prices and timelines are always confirmed in writing in your quote.</p><h3>Services</h3><p>We provide web design and development services as described in each agreed quote. Timelines depend on timely feedback and content from the client.</p><h3>Payments</h3><p>Payment milestones are listed in the quote. Work may be paused if an agreed payment is overdue.</p><h3>Ownership</h3><p>After full payment the client owns the final website and source code created for them. We may show the finished work in our portfolio unless agreed otherwise.</p>", 'sort_order' => 2, 'active' => 1]);
    }
}
