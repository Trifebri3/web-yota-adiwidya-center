<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scientific_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('scientific_articles', 'source_platform')) {
                $table->string('source_platform', 32)->default('omc')->after('is_verified');
            }
            if (! Schema::hasColumn('scientific_articles', 'hub_submission_id')) {
                $table->unsignedBigInteger('hub_submission_id')->nullable()->index()->after('source_platform');
            }
            if (! Schema::hasColumn('scientific_articles', 'status')) {
                $table->string('status', 32)->default('approved')->after('hub_submission_id');
            }
            if (! Schema::hasColumn('scientific_articles', 'reviewer_notes')) {
                $table->text('reviewer_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('scientific_articles', 'hub_author_name')) {
                $table->string('hub_author_name', 160)->nullable()->after('reviewer_notes');
            }
            if (! Schema::hasColumn('scientific_articles', 'co_authors')) {
                $table->json('co_authors')->nullable()->after('hub_author_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('scientific_articles', function (Blueprint $table) {
            foreach (['co_authors', 'hub_author_name', 'reviewer_notes', 'status', 'hub_submission_id', 'source_platform'] as $col) {
                if (Schema::hasColumn('scientific_articles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
