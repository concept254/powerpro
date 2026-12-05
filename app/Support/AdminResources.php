<?php

namespace App\Support;

use App\Models\Category;
use App\Models\ClientLogo;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slide;
use App\Models\TeamMember;

/**
 * One definition per admin-managed content type. Add a field here (plus a column and
 * the model's $fillable) and it appears in the admin form automatically.
 * Field: [label, type, rules, help]
 */
class AdminResources
{
    public static function get(string $key): array
    {
        $all = self::all();
        abort_unless(isset($all[$key]), 404);

        return $all[$key] + ['key' => $key];
    }

    public static function all(): array
    {
        $text = ['required', 'string', 'max:200'];
        $opt = ['nullable', 'string', 'max:255'];
        $long = ['nullable', 'string', 'max:30000'];
        $sort = ['nullable', 'integer', 'between:0,9999'];
        $url = ['nullable', 'string', 'max:255', 'regex:~^(/(?!/)|https?://|mailto:|tel:)~'];

        return [
            'products' => [
                'label' => 'Products', 'singular' => 'product', 'icon' => 'package', 'model' => Product::class,
                'slug_from' => 'name', 'columns' => ['image' => 'Image', 'name' => 'Name', 'brand' => 'Brand', 'price_label' => 'Price', 'stock_qty' => 'Qty', 'is_active' => 'Live'],
                'search' => ['name', 'sku', 'brand'],
                'fields' => [
                    'name' => ['Name', 'text', $text],
                    'category_id' => ['Category', 'select', ['nullable', 'exists:categories,id']],
                    'brand' => ['Brand', 'text', $opt],
                    'sku' => ['SKU / model code', 'text', $opt],
                    'price' => ['Price (R, incl. VAT)', 'number', ['nullable', 'numeric', 'min:0', 'max:999999999'], 'Leave empty for "Price on request".'],
                    'condition' => ['Condition', 'select', ['required', 'in:new,used,demo,refurbished']],
                    'stock_status' => ['Availability', 'select', ['required', 'in:in_stock,on_order,out_of_stock']],
                    'short_description' => ['Short description', 'textarea', ['nullable', 'string', 'max:500']],
                    'description' => ['Full description', 'markdown', $long],
                    'specs' => ['Specifications', 'textarea', $long, 'One per line, for example  Engine: Yanmar diesel'],
                    'image' => ['Main image', 'image', []],
                    'gallery' => ['Extra images', 'gallery', []],
                    'is_featured' => ['Show on home page', 'checkbox', []],
                    'is_active' => ['Visible on the site', 'checkbox', []],
                ],
            ],
            'categories' => [
                'label' => 'Categories', 'singular' => 'category', 'icon' => 'tags', 'model' => Category::class,
                'slug_from' => 'name', 'columns' => ['image' => 'Image', 'name' => 'Name', 'sort' => 'Order', 'is_active' => 'Live'], 'search' => ['name'],
                'fields' => [
                    'name' => ['Name', 'text', $text],
                    'description' => ['Description', 'textarea', $long],
                    'image' => ['Image', 'image', []],
                    'sort' => ['Order', 'number', $sort],
                    'is_active' => ['Visible', 'checkbox', []],
                ],
            ],
            'slides' => [
                'label' => 'Hero slides', 'singular' => 'slide', 'icon' => 'images', 'model' => Slide::class,
                'columns' => ['image' => 'Image', 'heading' => 'Heading', 'sort' => 'Order', 'is_active' => 'Live'], 'search' => ['heading'],
                'fields' => [
                    'heading' => ['Heading', 'text', $text],
                    'subheading' => ['Sub heading', 'text', $opt],
                    'intro' => ['Intro text', 'textarea', ['nullable', 'string', 'max:400']],
                    'image' => ['Background image', 'image', [], 'Best at 1600 x 800 pixels.'],
                    'button1_label' => ['Button 1 text', 'text', $opt],
                    'button1_url' => ['Button 1 link', 'text', $url, 'For example /shop'],
                    'button2_label' => ['Button 2 text', 'text', $opt],
                    'button2_url' => ['Button 2 link', 'text', $url],
                    'sort' => ['Order', 'number', $sort],
                    'is_active' => ['Visible', 'checkbox', []],
                ],
            ],
            'pages' => [
                'label' => 'Pages', 'singular' => 'page', 'icon' => 'file-text', 'model' => Page::class,
                'slug_from' => 'title', 'columns' => ['title' => 'Title', 'slug' => 'Address', 'is_published' => 'Live'], 'search' => ['title', 'slug'],
                'fields' => [
                    'title' => ['Heading', 'text', $text],
                    'subtitle' => ['Sub heading', 'text', $opt],
                    'intro' => ['Intro text', 'textarea', ['nullable', 'string', 'max:1000']],
                    'body' => ['Page content', 'markdown', $long],
                    'header_image' => ['Header image', 'image', []],
                    'meta_description' => ['Search engine description', 'text', $opt],
                    'show_in_footer' => ['Link in footer', 'checkbox', []],
                    'is_published' => ['Published', 'checkbox', []],
                ],
            ],
            'news' => [
                'label' => 'News', 'singular' => 'news item', 'icon' => 'newspaper', 'model' => Post::class,
                'slug_from' => 'title', 'columns' => ['image' => 'Image', 'title' => 'Title', 'published_at' => 'Date', 'is_published' => 'Live'], 'search' => ['title'],
                'fields' => [
                    'title' => ['Title', 'text', $text],
                    'excerpt' => ['Summary', 'textarea', ['nullable', 'string', 'max:500']],
                    'body' => ['Article', 'markdown', $long],
                    'image' => ['Image', 'image', []],
                    'published_at' => ['Publish date', 'date', ['required', 'date']],
                    'is_published' => ['Published', 'checkbox', []],
                ],
            ],
            'faqs' => [
                'label' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'circle-question-mark', 'model' => Faq::class,
                'columns' => ['question' => 'Question', 'sort' => 'Order', 'is_active' => 'Live'], 'search' => ['question'],
                'fields' => [
                    'question' => ['Question', 'text', $text],
                    'answer' => ['Answer', 'textarea', ['required', 'string', 'max:3000']],
                    'sort' => ['Order', 'number', $sort],
                    'is_active' => ['Visible', 'checkbox', []],
                ],
            ],
            'team' => [
                'label' => 'Team', 'singular' => 'team member', 'icon' => 'users', 'model' => TeamMember::class,
                'columns' => ['photo' => 'Photo', 'name' => 'Name', 'role' => 'Role', 'is_active' => 'Live'], 'search' => ['name', 'role'],
                'fields' => [
                    'name' => ['Name', 'text', $text],
                    'role' => ['Job title', 'text', $opt],
                    'bio' => ['Short bio', 'textarea', ['nullable', 'string', 'max:1000']],
                    'photo' => ['Photo', 'image', []],
                    'email' => ['Email', 'text', ['nullable', 'email', 'max:160']],
                    'sort' => ['Order', 'number', $sort],
                    'is_active' => ['Visible', 'checkbox', []],
                ],
            ],
            'clients' => [
                'label' => 'Client logos', 'singular' => 'client logo', 'icon' => 'handshake', 'model' => ClientLogo::class,
                'columns' => ['logo' => 'Logo', 'name' => 'Name', 'sort' => 'Order', 'is_active' => 'Live'], 'search' => ['name'],
                'fields' => [
                    'name' => ['Client name', 'text', $text],
                    'logo' => ['Logo', 'image', [], 'PNG or WebP. Without a logo the name is shown.'],
                    'url' => ['Website', 'text', $url],
                    'sort' => ['Order', 'number', $sort],
                    'is_active' => ['Visible', 'checkbox', []],
                ],
            ],
        ];
    }

    public static function options(string $field): array
    {
        return match ($field) {
            'category_id' => ['' => '— none —'] + Category::orderBy('name')->pluck('name', 'id')->all(),
            'condition' => Product::CONDITIONS,
            'stock_status' => Product::STOCK,
            default => [],
        };
    }
}
