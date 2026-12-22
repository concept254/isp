<?php

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\PageBanner;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Slide;
use App\Models\TeamMember;

/*
 * Every entry here becomes a full CRUD section in the super admin dashboard.
 * Field types: text, email, number, decimal, textarea, richtext, select, checkbox,
 *              image, lines (one item per line), pairs ("Title | text" per line),
 *              specs ("Key: value" per line), datetime, relation (select from a model).
 */
$seo = [
    ['meta_title', 'SEO title', 'text', ['help' => 'Shown in Google results. Leave blank to use the title.']],
    ['meta_description', 'SEO description', 'textarea', ['help' => 'Up to 160 characters works best.', 'rows' => 2]],
];

$f = fn (string $name, string $label, string $type = 'text', array $o = []) => ['name' => $name, 'label' => $label, 'type' => $type] + $o;
$seoFields = array_map(fn ($s) => $f($s[0], $s[1], $s[2], $s[3]), $seo);

return [
    'groups' => ['Content', 'Shop', 'News', 'Company'],

    'resources' => [
        'slides' => [
            'model' => Slide::class, 'label' => 'Home Slideshow', 'singular' => 'Slide', 'icon' => 'fa-solid fa-images', 'group' => 'Content',
            'scope' => ['type' => 'home'], 'search' => ['title', 'badge'], 'order' => 'sort',
            'columns' => [['image_url', 'Image', 'image'], ['title', 'Heading'], ['badge', 'Label'], ['sort', 'Order'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('badge', 'Small label above heading', 'text'),
                $f('title', 'Heading', 'text', ['required' => true]),
                $f('subtitle', 'Sub heading', 'textarea', ['rows' => 3]),
                $f('icon', 'Icon (Font Awesome class)', 'text', ['help' => 'e.g. fa-solid fa-shield-halved']),
                $f('image', 'Background image', 'image', ['help' => 'Optional. Leave empty to use generated artwork. You can also type art:laptop, art:server, art:shield, art:truck ...']),
                $f('cta1_label', 'Button 1 label', 'text'), $f('cta1_url', 'Button 1 link', 'text'),
                $f('cta2_label', 'Button 2 label', 'text'), $f('cta2_url', 'Button 2 link', 'text'),
                $f('sort', 'Order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
            'defaults' => ['type' => 'home'],
        ],
        'banners' => [
            'model' => PageBanner::class, 'label' => 'Page Headers & Content', 'singular' => 'Page', 'icon' => 'fa-solid fa-image', 'group' => 'Content',
            'search' => ['label', 'key'], 'order' => 'sort', 'no_create' => true, 'no_delete' => true,
            'columns' => [['image_url', 'Image', 'image'], ['label', 'Page'], ['title', 'Custom title'], ['overlay', 'Overlay %']],
            'fields' => [
                $f('image', 'Header image', 'image', ['help' => 'Upload a wide image (about 1920x600). Leave empty for generated artwork, or type art:laptop, art:server, art:shield, art:globe ...']),
                $f('title', 'Custom title (optional)', 'text', ['help' => 'Replaces the default page title. Does not apply to product, service or article pages.']),
                $f('intro', 'Custom intro (optional)', 'textarea', ['rows' => 2, 'help' => 'Replaces the default sentence under the title.']),
                $f('body', 'Page body content', 'richtext', ['help' => 'Main editable text for this page (add images with the picture button). Shown under the header on most pages; on Home and About it replaces the intro text. Leave empty to keep the default wording.']),
                $f('overlay', 'Dark overlay strength (0-100)', 'number', ['default' => 80, 'help' => 'Higher keeps text readable on bright photos.']),
            ],
        ],
        'pages' => [
            'model' => Page::class, 'label' => 'Pages', 'singular' => 'Page', 'icon' => 'fa-solid fa-file-lines', 'group' => 'Content',
            'search' => ['title', 'slug'], 'order' => 'sort',
            'columns' => [['title', 'Title'], ['slug', 'URL'], ['show_in_footer', 'In footer', 'bool'], ['is_published', 'Published', 'bool']],
            'fields' => array_merge([
                $f('title', 'Title', 'text', ['required' => true]),
                $f('slug', 'Slug', 'text', ['help' => 'Leave blank to generate from title. Page lives at /page/slug']),
                $f('intro', 'Intro', 'textarea', ['rows' => 2]),
                $f('content', 'Content', 'richtext'),
            ], $seoFields, [
                $f('sort', 'Order', 'number'), $f('show_in_footer', 'Show in footer', 'checkbox', ['default' => true]), $f('is_published', 'Published', 'checkbox', ['default' => true]),
            ]),
        ],
        'services' => [
            'model' => Service::class, 'label' => 'Services', 'singular' => 'Service', 'icon' => 'fa-solid fa-screwdriver-wrench', 'group' => 'Content',
            'search' => ['title', 'short'], 'order' => 'sort',
            'columns' => [['image_url', 'Image', 'image'], ['title', 'Title'], ['is_featured', 'Featured', 'bool'], ['is_active', 'Active', 'bool'], ['sort', 'Order']],
            'fields' => array_merge([
                $f('title', 'Title', 'text', ['required' => true]),
                $f('slug', 'Slug', 'text', ['help' => 'Leave blank to generate from title.']),
                $f('icon', 'Icon (Font Awesome class)', 'text'),
                $f('short', 'Short summary', 'textarea', ['rows' => 2]),
                $f('body', 'Full description', 'richtext'),
                $f('features', 'Key features', 'lines', ['help' => 'One per line']),
                $f('process', 'Process steps', 'pairs', ['help' => 'One per line: Step title | Description']),
                $f('image', 'Image', 'image'),
                $f('whatsapp_text', 'WhatsApp pre-filled message', 'text'),
            ], $seoFields, [
                $f('sort', 'Order', 'number'), $f('is_featured', 'Featured on home page', 'checkbox'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ]),
        ],
        'product-categories' => [
            'model' => ProductCategory::class, 'label' => 'Product Categories', 'singular' => 'Category', 'icon' => 'fa-solid fa-sitemap', 'group' => 'Shop',
            'search' => ['name'], 'order' => 'sort',
            'columns' => [['name', 'Name'], ['slug', 'Slug'], ['sort', 'Order'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('name', 'Name', 'text', ['required' => true]), $f('slug', 'Slug', 'text'),
                $f('icon', 'Icon (Font Awesome class)', 'text'),
                $f('art_kind', 'Artwork style for products without photos', 'select', ['options' => array_combine(\App\Support\Art::KINDS, \App\Support\Art::KINDS)]),
                $f('description', 'Description', 'textarea', ['rows' => 2]),
                $f('sort', 'Order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
            'slug_from' => 'name',
        ],
        'products' => [
            'model' => Product::class, 'label' => 'Products & Stock', 'singular' => 'Product', 'icon' => 'fa-solid fa-boxes-stacked', 'group' => 'Shop',
            'search' => ['name', 'sku', 'brand'], 'order' => 'id', 'with' => ['category'],
            'columns' => [['image_url', 'Image', 'image'], ['name', 'Product'], ['category.name', 'Category'], ['price', 'Price', 'money'], ['sale_price', 'Special', 'money'], ['stock_qty', 'Stock', 'stock'], ['is_featured', 'Featured', 'bool'], ['is_active', 'Active', 'bool']],
            'filters' => [['product_category_id', 'Category', ProductCategory::class, 'name']],
            'fields' => array_merge([
                $f('name', 'Product name', 'text', ['required' => true]),
                $f('slug', 'Slug', 'text'),
                $f('product_category_id', 'Category', 'relation', ['model' => ProductCategory::class, 'column' => 'name']),
                $f('sku', 'SKU', 'text'), $f('brand', 'Brand', 'text'),
                $f('condition', 'Condition', 'select', ['options' => ['New' => 'New', 'Refurbished' => 'Refurbished', 'Semi-new' => 'Semi-new', 'Disc Refurbs' => 'Disc Refurbs', 'Licence' => 'Licence', 'Used' => 'Used']]),
                $f('region', 'Sold from (region)', 'select', ['options' => ['za' => 'South Africa', 'mz' => 'Mozambique']]),
                $f('currency', 'Price currency', 'select', ['options' => ['ZAR' => 'ZAR (R)', 'MZN' => 'MZN (MT)']]),
                $f('price', 'Price (leave blank for "Request price")', 'decimal'),
                $f('sale_price', 'Special / sale price', 'decimal', ['help' => 'Must be lower than price to show as a special.']),
                $f('stock_qty', 'Stock count', 'number', ['required' => true]),
                $f('short', 'Short summary', 'textarea', ['rows' => 2]),
                $f('description', 'Description', 'richtext'),
                $f('specs', 'Specifications', 'specs', ['help' => 'One per line: Name: Value']),
                $f('image', 'Product image', 'image'),
            ], $seoFields, [
                $f('is_featured', 'Featured on home page', 'checkbox'), $f('is_special', 'Include in Specials', 'checkbox'), $f('is_active', 'Active (visible in shop)', 'checkbox', ['default' => true]),
            ]),
        ],
        'brands' => [
            'model' => Brand::class, 'label' => 'Brands', 'singular' => 'Brand', 'icon' => 'fa-solid fa-award', 'group' => 'Shop',
            'search' => ['name'], 'order' => 'sort',
            'columns' => [['logo_url', 'Logo', 'image'], ['name', 'Brand'], ['tagline', 'Tagline'], ['is_own', 'Our brand', 'bool'], ['is_active', 'Active', 'bool'], ['sort', 'Order']],
            'fields' => array_merge([
                $f('name', 'Brand name', 'text', ['required' => true]),
                $f('slug', 'Slug', 'text'),
                $f('tagline', 'Tagline', 'text'),
                $f('story', 'Brand story', 'richtext'),
                $f('logo', 'Logo', 'image'),
                $f('image', 'Banner image', 'image'),
                $f('sort', 'Order', 'number'),
            ], [], [
                $f('is_own', 'This is our own house brand (shown in the menu and on the home page)', 'checkbox'),
                $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ]),
            'slug_from' => 'name',
        ],
        'news-categories' => [
            'model' => NewsCategory::class, 'label' => 'News Categories', 'singular' => 'Category', 'icon' => 'fa-solid fa-tags', 'group' => 'News',
            'search' => ['name'], 'order' => 'sort',
            'columns' => [['name', 'Name'], ['slug', 'Slug'], ['sort', 'Order']],
            'fields' => [$f('name', 'Name', 'text', ['required' => true]), $f('slug', 'Slug', 'text'), $f('icon', 'Icon (Font Awesome class)', 'text'), $f('sort', 'Order', 'number')],
            'slug_from' => 'name',
        ],
        'news' => [
            'model' => NewsPost::class, 'label' => 'News Articles', 'singular' => 'Article', 'icon' => 'fa-solid fa-newspaper', 'group' => 'News',
            'search' => ['title', 'tags'], 'order' => 'published_at', 'with' => ['category'],
            'columns' => [['image_url', 'Image', 'image'], ['title', 'Title'], ['category.name', 'Category'], ['published_at', 'Published', 'date'], ['views', 'Views'], ['is_featured', 'Hero', 'bool'], ['is_published', 'Live', 'bool']],
            'fields' => array_merge([
                $f('title', 'Title', 'text', ['required' => true]), $f('slug', 'Slug', 'text'),
                $f('news_category_id', 'Category', 'relation', ['model' => NewsCategory::class, 'column' => 'name']),
                $f('excerpt', 'Excerpt', 'textarea', ['rows' => 2]),
                $f('body', 'Article', 'richtext'),
                $f('image', 'Cover image', 'image'),
                $f('icon', 'Artwork style when no image', 'select', ['options' => array_combine(\App\Support\Art::KINDS, \App\Support\Art::KINDS)]),
                $f('tags', 'Tags (comma separated)', 'text'),
                $f('author', 'Author', 'text', ['default' => 'ISP Technologies Team']),
                $f('reading_time', 'Reading time (minutes)', 'number', ['default' => 4]),
                $f('published_at', 'Publish date', 'datetime'),
            ], $seoFields, [
                $f('is_featured', 'Show in news hero slideshow', 'checkbox'), $f('is_published', 'Published', 'checkbox', ['default' => true]),
            ]),
        ],
        'gallery' => [
            'model' => GalleryItem::class, 'label' => 'Gallery', 'singular' => 'Gallery item', 'icon' => 'fa-solid fa-photo-film', 'group' => 'Content',
            'search' => ['title', 'category'], 'order' => 'sort',
            'columns' => [['image_url', 'Image', 'image'], ['title', 'Title'], ['category', 'Category'], ['sort', 'Order'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('title', 'Title', 'text', ['required' => true]), $f('caption', 'Caption', 'textarea', ['rows' => 2]),
                $f('category', 'Category', 'text', ['required' => true, 'default' => 'Operations']),
                $f('image', 'Photo', 'image'),
                $f('icon', 'Artwork style when no photo', 'select', ['options' => array_combine(\App\Support\Art::KINDS, \App\Support\Art::KINDS)]),
                $f('sort', 'Order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
        ],
        'faqs' => [
            'model' => Faq::class, 'label' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'fa-solid fa-circle-question', 'group' => 'Content',
            'search' => ['question', 'category'], 'order' => 'sort',
            'columns' => [['question', 'Question'], ['category', 'Category'], ['is_featured', 'On home', 'bool'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('category', 'Category', 'text', ['required' => true, 'default' => 'General']),
                $f('question', 'Question', 'text', ['required' => true]), $f('answer', 'Answer', 'textarea', ['required' => true, 'rows' => 5]),
                $f('sort', 'Order', 'number'), $f('is_featured', 'Show on home page', 'checkbox'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
        ],
        'team' => [
            'model' => TeamMember::class, 'label' => 'Team Members', 'singular' => 'Team member', 'icon' => 'fa-solid fa-people-group', 'group' => 'Company',
            'search' => ['name', 'role'], 'order' => 'sort',
            'columns' => [['name', 'Name'], ['role', 'Role'], ['sort', 'Order'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('name', 'Name / team', 'text', ['required' => true]), $f('role', 'Role', 'text', ['required' => true]),
                $f('bio', 'Short bio', 'textarea', ['rows' => 3]),
                $f('photo', 'Photo', 'image'), $f('icon', 'Icon when no photo', 'text', ['help' => 'e.g. fa-solid fa-user-shield']),
                $f('email', 'Email', 'email'), $f('linkedin', 'LinkedIn URL', 'text'),
                $f('sort', 'Order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
        ],
        'clients' => [
            'model' => Client::class, 'label' => 'Client Logos', 'singular' => 'Client', 'icon' => 'fa-solid fa-building', 'group' => 'Company',
            'search' => ['name'], 'order' => 'sort',
            'columns' => [['name', 'Name'], ['sort', 'Order'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('name', 'Client name', 'text', ['required' => true]),
                $f('logo', 'Logo', 'image', ['help' => 'Upload a transparent PNG or SVG. Without a logo the name is shown as a wordmark.']),
                $f('url', 'Website', 'text'),
                $f('sort', 'Order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
        ],
        'branches' => [
            'model' => Branch::class, 'label' => 'Branches & Offices', 'singular' => 'Branch', 'icon' => 'fa-solid fa-location-dot', 'group' => 'Company',
            'search' => ['name', 'city', 'country'], 'order' => 'sort',
            'columns' => [['name', 'Name'], ['type', 'Type'], ['country', 'Country'], ['city', 'City'], ['is_hq', 'HQ', 'bool'], ['is_active', 'Active', 'bool']],
            'fields' => [
                $f('name', 'Branch name', 'text', ['required' => true]),
                $f('type', 'Type', 'select', ['options' => ['Head Office' => 'Head Office', 'Branch' => 'Branch', 'Drop-off Facility' => 'Drop-off Facility', 'Collection Point' => 'Collection Point', 'Partner Network' => 'Partner Network']]),
                $f('country', 'Country', 'text', ['required' => true]), $f('city', 'City', 'text'),
                $f('address', 'Address', 'text'), $f('phone', 'Phone', 'text'), $f('email', 'Email', 'email'),
                $f('whatsapp', 'WhatsApp number (digits only, with country code)', 'text'),
                $f('map_query', 'Map search text', 'text', ['help' => 'What Google Maps should search for, e.g. an address.']),
                $f('notes', 'Notes', 'textarea', ['rows' => 3]),
                $f('sort', 'Order', 'number'), $f('is_hq', 'Head office', 'checkbox'), $f('is_active', 'Active', 'checkbox', ['default' => true]),
            ],
        ],
    ],
];
