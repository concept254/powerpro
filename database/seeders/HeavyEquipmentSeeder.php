<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Adds heavy machinery, tractors, news and the financing section on top of
 * whatever is already in the database. Nothing existing is changed or removed: every row is
 * matched by slug or text first, and only created when missing. Safe to run more than once.
 *
 *   php artisan db:seed --class=HeavyEquipmentSeeder --force
 */
class HeavyEquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__.'/data/heavy.php';

        foreach ([
            'home_financing' => '1',
            'financing_title' => 'Finance your next machine',
            'financing_text' => 'Spread the cost of an excavator, tractor or loader with instalment sale or lease finance. Estimate your monthly instalment in seconds.',
        ] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');

        // Categories are not created here. Products join an existing category with the same slug
        // (excavators, loaders-backhoes, dozers-graders, tractors, farm-implements, material-handling,
        // attachments, compaction) and are otherwise left uncategorised, ready to assign in the admin.
        $categories = Category::pluck('id', 'slug');

        // Created in the listed order, so ids rise in the same C/T/O alternation.
        foreach ($data['products'] as [$cat, $name, $brand, $sku, $price, $art, $featured, $short, $specs, $condition]) {
            $slug = Str::slug($name);
            if (Product::where('slug', $slug)->exists()) {
                continue;
            }
            $product = new Product([
                'category_id' => $categories[$cat] ?? null, 'name' => $name, 'slug' => $slug, 'brand' => $brand, 'sku' => $sku,
                'price' => $price, 'image' => "images/products/{$art}.svg", 'is_featured' => $featured,
                'short_description' => $short,
                'description' => $short."\n\nAsk us for current availability, warranty terms and a delivery price to your site.",
                'specs' => $specs, 'condition' => $condition, 'stock_status' => 'on_order', 'is_active' => true,
            ]);
            $product->save();
        }

        $f = $data['financing'];
        if (! Page::where('slug', 'financing')->exists()) {
            $page = new Page(['slug' => 'financing', 'title' => $f['title'], 'subtitle' => $f['subtitle'], 'intro' => $f['intro'],
                'body' => $f['body'], 'show_in_footer' => false, 'is_published' => true]);
            $page->is_system = true;
            $page->save();
        }

        $sort = (int) Faq::max('sort');
        foreach ($data['faqs'] as [$question, $answer]) {
            if (! Faq::where('question', $question)->exists()) {
                Faq::create(compact('question', 'answer') + ['sort' => ++$sort, 'is_active' => true]);
            }
        }

        // Financing articles come first (newest), the rest follow every few days.
        foreach ($data['posts'] as $i => [$title, $excerpt, $body, $art]) {
            Post::firstOrCreate(['slug' => Str::slug($title)], compact('title', 'excerpt', 'body') + [
                'image' => "images/products/{$art}.svg", 'published_at' => now()->subHours(3)->subDays($i * 3), 'is_published' => true,
            ]);
        }
    }
}
