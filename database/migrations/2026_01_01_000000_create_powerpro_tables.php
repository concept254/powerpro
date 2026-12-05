<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('role', 20)->default('customer');
            $t->boolean('is_active')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('sku')->nullable();
            $t->string('brand')->nullable();
            $t->text('short_description')->nullable();
            $t->longText('description')->nullable();
            $t->text('specs')->nullable();
            $t->decimal('price', 12, 2)->nullable();
            $t->string('condition', 20)->default('new');
            $t->unsignedInteger('stock_qty')->default(0);
            $t->string('stock_status', 20)->default('on_order');
            $t->string('image')->nullable();
            $t->json('gallery')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->integer('change');
            $t->unsignedInteger('balance');
            $t->string('note')->nullable();
            $t->timestamps();
        });
        Schema::create('slides', function (Blueprint $t) {
            $t->id();
            $t->string('heading');
            $t->string('subheading')->nullable();
            $t->text('intro')->nullable();
            $t->string('image')->nullable();
            $t->string('button1_label')->nullable();
            $t->string('button1_url')->nullable();
            $t->string('button2_label')->nullable();
            $t->string('button2_url')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->text('intro')->nullable();
            $t->longText('body')->nullable();
            $t->string('header_image')->nullable();
            $t->string('meta_description')->nullable();
            $t->boolean('show_in_footer')->default(false);
            $t->boolean('is_published')->default(true);
            $t->boolean('is_system')->default(false);
            $t->timestamps();
        });
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });
        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('role')->nullable();
            $t->text('bio')->nullable();
            $t->string('photo')->nullable();
            $t->string('email')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('client_logos', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('logo')->nullable();
            $t->string('url')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->string('type', 20);
            $t->string('status', 20)->default('new');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('location')->nullable();
            $t->string('subject')->nullable();
            $t->text('message')->nullable();
            $t->decimal('total', 14, 2)->default(0);
            $t->text('admin_notes')->nullable();
            $t->timestamps();
        });
        Schema::create('enquiry_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('sku')->nullable();
            $t->decimal('price', 12, 2)->nullable();
            $t->unsignedInteger('qty')->default(1);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['enquiry_items', 'enquiries', 'subscribers', 'client_logos', 'team_members', 'faqs', 'posts', 'pages', 'slides', 'stock_movements', 'products', 'categories', 'settings', 'password_reset_tokens', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
