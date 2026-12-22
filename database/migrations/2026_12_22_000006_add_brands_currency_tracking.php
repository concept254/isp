<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('tagline')->nullable();
            $t->longText('story')->nullable();
            $t->string('logo')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_own')->default(false);
            $t->boolean('is_active')->default(true);
            $t->integer('sort')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 300)->nullable();
            $t->timestamps();
        });

        Schema::table('products', function (Blueprint $t) {
            $t->string('currency', 3)->default('ZAR')->after('sale_price');
            $t->string('region', 2)->default('za')->after('currency'); // za | mz
        });

        Schema::table('orders', function (Blueprint $t) {
            $t->string('currency', 3)->default('ZAR')->after('subtotal');
            $t->string('payment_choice')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['currency', 'payment_choice']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['currency', 'region']));
        Schema::dropIfExists('brands');
    }
};
