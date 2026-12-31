<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('social_products') && ! Schema::hasColumn('social_products', 'gallery_images')) {
            Schema::table('social_products', function (Blueprint $table) {
                $table->json('gallery_images')->nullable()->after('banner_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('social_products') && Schema::hasColumn('social_products', 'gallery_images')) {
            Schema::table('social_products', function (Blueprint $table) {
                $table->dropColumn('gallery_images');
            });
        }
    }
};
