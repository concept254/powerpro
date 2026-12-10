<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ClientLogo;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/** Safe to run again: existing rows are left as you edited them. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();

        foreach (require __DIR__.'/data/settings.php' as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');

        $catalogue = require __DIR__.'/data/catalogue.php';
        $categories = [];
        $sort = 0;
        foreach ($catalogue['categories'] as $slug => [$name, $art, $description]) {
            $categories[$slug] = Category::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $description, 'image' => "images/products/{$art}.svg", 'sort' => ++$sort, 'is_active' => true,
            ]);
        }
        foreach ($catalogue['products'] as $row) {
            [$category, $name, $brand, $sku, $price, $art, $featured, $short, $specs] = $row;
            Product::firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $categories[$category]->id, 'name' => $name, 'brand' => $brand, 'sku' => $sku, 'price' => $price,
                'image' => "images/products/{$art}.svg", 'is_featured' => $featured, 'short_description' => $short,
                'description' => $short."\n\nAsk us for current availability, warranty terms and a delivery price to your site.",
                'specs' => $specs, 'condition' => $row[9] ?? 'new', 'stock_status' => 'on_order', 'is_active' => true,
            ]);
        }

        $content = require __DIR__.'/data/content.php';

        if (! Slide::exists()) {
            foreach ($content['slides'] as $i => $slide) {
                Slide::create($slide + ['sort' => $i + 1, 'is_active' => true]);
            }
        }
        foreach ($content['pages'] as $slug => [$title, $subtitle, $intro, $body, $system, $footer]) {
            if (! Page::where('slug', $slug)->exists()) {
                $page = new Page(compact('slug', 'title', 'subtitle', 'intro', 'body') + ['show_in_footer' => $footer, 'is_published' => true]);
                $page->is_system = $system;
                $page->save();
            }
        }
        if (! Faq::exists()) {
            foreach ($content['faqs'] as $i => [$question, $answer]) {
                Faq::create(compact('question', 'answer') + ['sort' => $i + 1, 'is_active' => true]);
            }
        }
        if (! TeamMember::exists()) {
            foreach ($content['team'] as $i => [$name, $role, $bio]) {
                TeamMember::create(compact('name', 'role', 'bio') + ['sort' => $i + 1, 'is_active' => true]);
            }
        }
        if (! ClientLogo::exists()) {
            foreach ($content['clients'] as $i => $name) {
                ClientLogo::create(['name' => $name, 'sort' => $i + 1, 'is_active' => true]);
            }
        }
        foreach ($content['posts'] as $i => [$title, $excerpt, $body, $art]) {
            Post::firstOrCreate(['slug' => Str::slug($title)], compact('title', 'excerpt', 'body') + [
                'image' => "images/products/{$art}.svg", 'published_at' => now()->subDays($i * 9 + 1), 'is_published' => true,
            ]);
        }

        $this->call(HeavyEquipmentSeeder::class);
    }

    private function admin(): void
    {
        if (User::where('role', 'super_admin')->exists()) {
            return;
        }
        $email = config('shop.admin.email');
        $password = config('shop.admin.password') ?: Str::password(14, symbols: false);

        $user = User::firstOrNew(['email' => $email]);
        $user->fill(['name' => config('shop.admin.name'), 'password' => $password]);
        $user->role = 'super_admin';
        $user->is_active = true;
        $user->save();

        $this->command?->warn("Super admin: {$email}");
        $this->command?->warn(config('shop.admin.password') ? 'Password: the ADMIN_PASSWORD from .env' : "Generated password: {$password}  (shown once, save it now)");
    }
}
