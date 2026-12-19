<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->text('intro')->nullable();
            $t->longText('content')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->boolean('is_published')->default(true);
            $t->boolean('show_in_footer')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('slides', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('home'); // home | news
            $t->string('badge')->nullable();
            $t->string('title');
            $t->text('subtitle')->nullable();
            $t->string('icon')->nullable();
            $t->string('image')->nullable();
            $t->string('cta1_label')->nullable();
            $t->string('cta1_url')->nullable();
            $t->string('cta2_label')->nullable();
            $t->string('cta2_url')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->string('short', 400)->nullable();
            $t->longText('body')->nullable();
            $t->json('features')->nullable();
            $t->json('process')->nullable();
            $t->string('image')->nullable();
            $t->string('whatsapp_text')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->string('art_kind')->nullable();
            $t->text('description')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('sku')->nullable()->index();
            $t->string('brand')->nullable()->index();
            $t->string('condition')->default('Refurbished');
            $t->decimal('price', 12, 2)->nullable();
            $t->decimal('sale_price', 12, 2)->nullable();
            $t->integer('stock_qty')->default(0);
            $t->string('short', 400)->nullable();
            $t->longText('description')->nullable();
            $t->json('specs')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_special')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('views')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->timestamps();
        });

        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('role');
            $t->text('bio')->nullable();
            $t->string('photo')->nullable();
            $t->string('icon')->nullable();
            $t->string('email')->nullable();
            $t->string('linkedin')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('category')->default('General');
            $t->string('question');
            $t->text('answer');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('logo')->nullable();
            $t->string('url')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('type')->default('Office');
            $t->string('country');
            $t->string('city')->nullable();
            $t->string('address')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('whatsapp')->nullable();
            $t->string('map_query')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('is_hq')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('news_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('news_posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('news_category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('excerpt', 500)->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->string('icon')->nullable();
            $t->string('author')->default('ISP Technologies Team');
            $t->string('tags')->nullable();
            $t->unsignedSmallInteger('reading_time')->default(4);
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('caption', 400)->nullable();
            $t->string('category')->default('General');
            $t->string('image')->nullable();
            $t->string('icon')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('name')->nullable();
            $t->string('token', 64)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamp('subscribed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['subscribers', 'gallery_items', 'news_posts', 'news_categories', 'branches', 'clients', 'faqs', 'team_members', 'products', 'product_categories', 'services', 'slides', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
