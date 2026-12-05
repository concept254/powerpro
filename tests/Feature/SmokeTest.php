<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_public_pages_load(): void
    {
        $slug = Product::first()->slug;
        foreach (['/', '/about', '/faqs', '/contact', '/news', '/shop', "/shop/{$slug}", '/shop?q=yanmar', '/cart', '/login', '/register', '/forgot-password', '/info/privacy', '/info/terms', '/info/delivery'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_cart_to_quote_request(): void
    {
        $product = Product::first();
        $this->post("/cart/{$product->id}", ['qty' => 2])->assertRedirect();
        $this->get('/checkout')->assertOk()->assertSee($product->name);
        $this->post('/checkout', ['action' => 'quote', 'name' => 'Test Buyer', 'email' => 'buyer@example.com', 'phone' => '0820000000'])
            ->assertRedirect('/checkout/done');
        $this->get('/checkout/done')->assertOk();
        $this->assertSame(2, Enquiry::first()->items()->first()->qty);
    }

    public function test_cart_to_whatsapp(): void
    {
        $this->post('/cart/'.Product::first()->id);
        $response = $this->post('/checkout', ['action' => 'whatsapp', 'name' => 'Test Buyer', 'phone' => '0820000000']);
        $this->assertStringStartsWith('https://wa.me/', $response->headers->get('Location'));
    }

    public function test_admin_screens_load_for_super_admin(): void
    {
        $this->actingAs(User::where('role', 'super_admin')->first());
        foreach (['', '/enquiries', '/stock', '/subscribers', '/users', '/users/create', '/settings', '/settings/contact', '/settings/home'] as $url) {
            $this->get('/admin'.$url)->assertOk();
        }
        foreach (['products', 'categories', 'slides', 'pages', 'news', 'faqs', 'team', 'clients'] as $resource) {
            $this->get("/admin/content/{$resource}")->assertOk();
            $this->get("/admin/content/{$resource}/create")->assertOk();
        }
    }

    public function test_customers_cannot_open_admin(): void
    {
        $this->post('/register', ['name' => 'Customer', 'email' => 'c@example.com', 'password' => 'password123', 'password_confirmation' => 'password123']);
        $this->actingAs(User::where('email', 'c@example.com')->first())->get('/admin')->assertForbidden();
    }
}
