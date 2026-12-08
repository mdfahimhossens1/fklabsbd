<?php
/* Admin CRUD definitions. Each entity becomes a full list / add / edit / delete screen. */
function F(string $n, string $l, string $t = 'text', array $o = []): array { return ['name' => $n, 'label' => $l, 'type' => $t] + $o; }

return [
    'hero_slides' => [
        'table' => 'hero_slides', 'label' => 'Hero Slides', 'one' => 'slide', 'icon' => 'fa-images', 'group' => 'Home page',
        'help' => 'The big slider at the top of the home page. Put *stars* around a word in the title to highlight it. Add a background photo for a full-banner image slide, or leave the photo empty to keep the animated design.',
        'list' => [['image', 'Photo', 'image'], ['title', 'Title'], ['chip', 'Label'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [
            F('chip', 'Small label above title'),
            F('title', 'Title', 'textarea', ['rows' => 2, 'req' => 1, 'help' => 'Use *word* to highlight a word. A new line makes a line break.']),
            F('intro', 'Intro text', 'textarea', ['rows' => 3]),
            F('btn1_text', 'Button 1 text', 'text', ['half' => 1]), F('btn1_url', 'Button 1 link', 'text', ['half' => 1, 'help' => 'Example: /contact']),
            F('btn2_text', 'Button 2 text', 'text', ['half' => 1]), F('btn2_url', 'Button 2 link', 'text', ['half' => 1]),
            F('image', 'Background photo (optional)', 'image', ['help' => 'Best size: 1920×1000 or larger.']),
        ],
    ],
    'stats' => [
        'table' => 'stats', 'label' => 'Stats Numbers', 'one' => 'stat', 'icon' => 'fa-chart-simple', 'group' => 'Home page',
        'help' => 'The counters shown under the hero slider.',
        'list' => [['number', 'Number'], ['suffix', 'Suffix'], ['label', 'Label'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('number', 'Number', 'text', ['req' => 1, 'half' => 1]), F('suffix', 'Suffix (+ or %)', 'text', ['half' => 1]), F('label', 'Label', 'text', ['req' => 1]), F('icon', 'Icon', 'icon')],
    ],
    'why_us' => [
        'table' => 'why_us', 'label' => 'Why Choose Us', 'one' => 'reason', 'icon' => 'fa-thumbs-up', 'group' => 'Home page',
        'list' => [['title', 'Title'], ['text', 'Text'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('title', 'Title', 'text', ['req' => 1]), F('text', 'Text', 'textarea', ['rows' => 3]), F('icon', 'Icon', 'icon')],
    ],
    'process_steps' => [
        'table' => 'process_steps', 'label' => 'Work Process', 'one' => 'step', 'icon' => 'fa-list-check', 'group' => 'Home page',
        'list' => [['title', 'Step'], ['text', 'Text'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('title', 'Step title', 'text', ['req' => 1]), F('text', 'Text', 'textarea', ['rows' => 3]), F('icon', 'Icon', 'icon')],
    ],

    'services' => [
        'table' => 'services', 'label' => 'Services', 'one' => 'service', 'icon' => 'fa-layer-group', 'group' => 'Business', 'slug_from' => 'title', 'view' => '/service/',
        'list' => [['image', 'Image', 'image'], ['title', 'Service'], ['short', 'Short text'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [
            F('title', 'Service name', 'text', ['req' => 1]), F('icon', 'Icon', 'icon'),
            F('short', 'Short description (shown on cards)', 'textarea', ['rows' => 2]),
            F('body', 'Full description (service page)', 'rich'),
            F('features', 'Features / what is included (one per line)', 'lines'),
            F('image', 'Image (optional)', 'image'),
        ],
    ],
    'packages' => [
        'table' => 'packages', 'label' => 'Packages & Pricing', 'one' => 'package', 'icon' => 'fa-tags', 'group' => 'Business',
        'help' => 'Packages with the same "Group" appear together under one tab. Prices are free text, so you can write ৳9,999, $199 or Custom.',
        'list' => [['category', 'Group'], ['name', 'Package'], ['price', 'Price'], ['featured', 'Highlighted', 'bool'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [
            F('category', 'Group / tab name', 'text', ['req' => 1, 'half' => 1, 'help' => 'Example: Websites, Web Apps']), F('name', 'Package name', 'text', ['req' => 1, 'half' => 1]),
            F('price', 'Price', 'text', ['half' => 1, 'help' => 'Example: ৳9,999']), F('period', 'Price note', 'text', ['half' => 1, 'help' => 'Example: one-time, starting from, per month']),
            F('tagline', 'Short tagline'),
            F('features', 'Features (one per line)', 'lines'),
            F('badge', 'Badge text', 'text', ['half' => 1, 'help' => 'Example: Most popular']), F('cta_text', 'Button text', 'text', ['half' => 1]),
            F('featured', 'Highlight this package (dark card)', 'bool'),
        ],
    ],
    'projects' => [
        'table' => 'projects', 'label' => 'Portfolio Projects', 'one' => 'project', 'icon' => 'fa-briefcase', 'group' => 'Business', 'slug_from' => 'title', 'view' => '/project/',
        'list' => [['image', 'Image', 'image'], ['title', 'Project'], ['category', 'Category'], ['featured', 'Featured', 'bool'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [
            F('title', 'Project name', 'text', ['req' => 1]),
            F('category', 'Category', 'text', ['half' => 1, 'help' => 'Example: Website, E-commerce, Web App, WordPress']), F('status', 'Status', 'text', ['half' => 1, 'help' => 'Example: Completed, In progress']),
            F('short', 'Short description', 'textarea', ['rows' => 2]),
            F('body', 'Full details', 'rich'),
            F('image', 'Cover image', 'image', ['help' => 'Best size: 1200×800.']),
            F('tech', 'Technologies (comma separated)', 'text', ['half' => 1]), F('url', 'Live website link', 'url', ['half' => 1]),
            F('client', 'Client name (optional)', 'text', ['half' => 1]), F('year', 'Year', 'text', ['half' => 1]),
            F('featured', 'Featured (shown first on home page)', 'bool'),
        ],
    ],
    'team' => [
        'table' => 'team', 'label' => 'Team Members', 'one' => 'team member', 'icon' => 'fa-users', 'group' => 'Business', 'slug_from' => 'name', 'view' => '/team/',
        'help' => 'Each member gets their own profile page. Use the formats shown below each box.',
        'list' => [['photo', 'Photo', 'image'], ['name', 'Name'], ['role', 'Role'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [
            F('name', 'Full name', 'text', ['req' => 1, 'half' => 1]), F('role', 'Role / title', 'text', ['half' => 1]),
            F('photo', 'Photo', 'image', ['help' => 'A square or portrait photo works best (800×1000).']),
            F('short', 'Short intro (shown on cards)', 'textarea', ['rows' => 2]),
            F('bio', 'Full biography (blank line = new paragraph)', 'textarea', ['rows' => 9]),
            F('skills', 'Skills (one per line:  Skill | percentage)', 'lines', ['help' => 'Example:  Laravel|90']),
            F('experience', 'Experience (one per line:  Period | Title | Company | Description)', 'lines', ['help' => 'Example:  2025 – Present|PHP Laravel Developer|UY Lab IT|What you do there']),
            F('education', 'Education (one per line:  Period | Degree | Institution)', 'lines'),
            F('achievements', 'Achievements (one per line)', 'lines'),
            F('email', 'Email', 'text', ['half' => 1]), F('phone', 'Phone', 'text', ['half' => 1]),
            F('location', 'Location', 'text'),
            F('facebook', 'Facebook URL', 'url', ['half' => 1]), F('linkedin', 'LinkedIn URL', 'url', ['half' => 1]),
            F('github', 'GitHub URL', 'url', ['half' => 1]), F('website', 'Personal website', 'url', ['half' => 1]),
        ],
    ],
    'testimonials' => [
        'table' => 'testimonials', 'label' => 'Testimonials', 'one' => 'testimonial', 'icon' => 'fa-comment-dots', 'group' => 'Business',
        'help' => 'The testimonials section appears on the website only when you add at least one.',
        'list' => [['photo', 'Photo', 'image'], ['name', 'Client'], ['role', 'Role'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('name', 'Client name', 'text', ['req' => 1, 'half' => 1]), F('role', 'Role / company', 'text', ['half' => 1]), F('text', 'What they said', 'textarea', ['rows' => 4, 'req' => 1]), F('rating', 'Rating (1–5)', 'number', ['half' => 1]), F('photo', 'Photo', 'image')],
    ],
    'clients' => [
        'table' => 'clients', 'label' => 'Client Logos', 'one' => 'client', 'icon' => 'fa-handshake', 'group' => 'Business',
        'help' => 'The client logo strip appears only when you add at least one logo.',
        'list' => [['logo', 'Logo', 'image'], ['name', 'Client'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('name', 'Client name', 'text', ['req' => 1]), F('logo', 'Logo', 'image'), F('url', 'Website (optional)', 'url')],
    ],
    'tech' => [
        'table' => 'tech', 'label' => 'Tools & Technologies', 'one' => 'tool', 'icon' => 'fa-screwdriver-wrench', 'group' => 'Business',
        'list' => [['name', 'Name'], ['icon', 'Icon'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('name', 'Name', 'text', ['req' => 1]), F('icon', 'Icon', 'icon', ['help' => 'Brand icons look like: fab fa-laravel, fab fa-react. Browse all at fontawesome.com/icons'])],
    ],
    'faqs' => [
        'table' => 'faqs', 'label' => 'FAQ', 'one' => 'question', 'icon' => 'fa-circle-question', 'group' => 'Business',
        'list' => [['question', 'Question'], ['sort_order', 'Order'], ['active', 'Live', 'bool']],
        'fields' => [F('question', 'Question', 'text', ['req' => 1]), F('answer', 'Answer', 'textarea', ['rows' => 5, 'req' => 1])],
    ],

    'posts' => [
        'table' => 'posts', 'label' => 'Blog Posts', 'one' => 'post', 'icon' => 'fa-newspaper', 'group' => 'Content', 'slug_from' => 'title', 'view' => '/blog/', 'nocommon' => 1, 'order' => 'published_at DESC, id DESC',
        'list' => [['image', 'Image', 'image'], ['title', 'Title'], ['category', 'Category'], ['published_at', 'Date', 'date'], ['status', 'Status', 'status']],
        'fields' => [
            F('title', 'Title', 'text', ['req' => 1]),
            F('category', 'Category', 'text', ['half' => 1]), F('author', 'Author', 'text', ['half' => 1]),
            F('excerpt', 'Short summary', 'textarea', ['rows' => 2]),
            F('body', 'Article', 'rich'),
            F('image', 'Cover image', 'image'),
            F('status', 'Status', 'select', ['half' => 1, 'options' => ['published' => 'Published', 'draft' => 'Draft']]), F('published_at', 'Publish date', 'datetime', ['half' => 1]),
        ],
    ],
    'pages' => [
        'table' => 'pages', 'label' => 'Extra Pages', 'one' => 'page', 'icon' => 'fa-file-lines', 'group' => 'Content', 'slug_from' => 'title', 'view' => '/page/', 'nocommon' => 1,
        'help' => 'Simple text pages such as Privacy Policy or Terms. Link to them from Menu & Footer settings.',
        'list' => [['title', 'Title'], ['slug', 'Address']],
        'fields' => [F('title', 'Title', 'text', ['req' => 1]), F('body', 'Content', 'rich')],
    ],
];
