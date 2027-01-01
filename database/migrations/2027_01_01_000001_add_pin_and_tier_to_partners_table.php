<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            if (! Schema::hasColumn('partners', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('partners', 'tier')) {
                $table->string('tier', 32)->default('standard')->after('is_pinned');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            if (Schema::hasColumn('partners', 'tier')) {
                $table->dropColumn('tier');
            }
            if (Schema::hasColumn('partners', 'is_pinned')) {
                $table->dropColumn('is_pinned');
            }
        });
    }
};
