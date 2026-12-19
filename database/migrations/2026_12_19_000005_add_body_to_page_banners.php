<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_banners', function (Blueprint $t) {
            $t->longText('body')->nullable()->after('intro');
        });
    }

    public function down(): void
    {
        Schema::table('page_banners', function (Blueprint $t) {
            $t->dropColumn('body');
        });
    }
};
