<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('email');
            $t->string('phone');
            $t->string('company')->nullable();
            $t->string('address')->nullable();
            $t->string('city')->nullable();
            $t->string('country')->nullable();
            $t->text('notes')->nullable();
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->boolean('has_quote_items')->default(false);
            $t->string('status')->default('pending'); // pending|processing|completed|cancelled
            $t->string('payment_method')->default('invoice'); // invoice|eft|gateway (future)
            $t->string('payment_status')->default('unpaid');
            $t->string('gateway_ref')->nullable();
            $t->text('admin_notes')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('sku')->nullable();
            $t->decimal('price', 12, 2)->nullable(); // null = price on request
            $t->unsignedInteger('qty')->default(1);
            $t->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('contact'); // contact|service|product|price
            $t->string('subject')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->text('message');
            $t->string('status')->default('new'); // new|open|closed
            $t->text('admin_notes')->nullable();
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('subject');
            $t->string('category')->default('General');
            $t->string('priority')->default('normal'); // low|normal|high|urgent
            $t->string('status')->default('open'); // open|pending|resolved|closed
            $t->timestamps();
        });

        Schema::create('ticket_replies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('body');
            $t->boolean('is_staff')->default(false);
            $t->timestamps();
        });

        Schema::create('page_views', function (Blueprint $t) {
            $t->id();
            $t->string('path', 500);
            $t->string('section', 60)->index();
            $t->foreignId('user_id')->nullable();
            $t->string('session_id', 80)->nullable()->index();
            $t->string('ip', 64)->nullable();
            $t->string('user_agent', 300)->nullable();
            $t->string('referrer', 500)->nullable();
            $t->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable();
            $t->string('action', 60)->index();
            $t->string('description', 500)->nullable();
            $t->string('ip', 64)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'page_views', 'ticket_replies', 'tickets', 'inquiries', 'order_items', 'orders'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
