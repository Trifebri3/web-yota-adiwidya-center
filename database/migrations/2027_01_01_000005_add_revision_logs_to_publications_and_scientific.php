<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            if (! Schema::hasColumn('publications', 'revision_logs')) {
                $table->json('revision_logs')->nullable()->after('reviewer_notes');
            }
        });

        Schema::table('scientific_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('scientific_articles', 'revision_logs')) {
                $table->json('revision_logs')->nullable()->after('reviewer_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            if (Schema::hasColumn('publications', 'revision_logs')) {
                $table->dropColumn('revision_logs');
            }
        });

        Schema::table('scientific_articles', function (Blueprint $table) {
            if (Schema::hasColumn('scientific_articles', 'revision_logs')) {
                $table->dropColumn('revision_logs');
            }
        });
    }
};
