<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            if (! Schema::hasColumn('publications', 'is_official')) {
                $table->boolean('is_official')->default(true)->after('is_verified');
            }
            if (! Schema::hasColumn('publications', 'source_platform')) {
                $table->string('source_platform', 32)->default('omc')->after('is_official');
            }
            if (! Schema::hasColumn('publications', 'hub_submission_id')) {
                $table->unsignedBigInteger('hub_submission_id')->nullable()->index()->after('source_platform');
            }
            if (! Schema::hasColumn('publications', 'status')) {
                $table->string('status', 32)->default('approved')->after('hub_submission_id');
            }
            if (! Schema::hasColumn('publications', 'reviewer_notes')) {
                $table->text('reviewer_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('publications', 'co_authors')) {
                $table->json('co_authors')->nullable()->after('reviewer_notes');
            }
            if (! Schema::hasColumn('publications', 'hub_source_ref')) {
                $table->string('hub_source_ref', 255)->nullable()->after('co_authors');
            }
        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            foreach (['hub_source_ref', 'co_authors', 'reviewer_notes', 'status', 'hub_submission_id', 'source_platform', 'is_official'] as $col) {
                if (Schema::hasColumn('publications', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
