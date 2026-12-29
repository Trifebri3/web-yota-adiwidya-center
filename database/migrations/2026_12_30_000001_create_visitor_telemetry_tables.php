<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visitor_profiles')) {
            Schema::create('visitor_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('visitor_uuid', 64)->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('consent_status', 32)->default('pending')->index(); // pending, accepted_all, essential_only, custom
                $table->json('consent_preferences')->nullable();
                $table->timestamp('consented_at')->nullable();
                $table->string('ip_address', 45)->nullable()->index();
                $table->string('country', 100)->nullable()->index();
                $table->string('region', 100)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('timezone', 64)->nullable();
                $table->string('device_type', 32)->nullable()->index(); // desktop, mobile, tablet, bot
                $table->string('browser', 64)->nullable();
                $table->string('os', 64)->nullable();
                $table->string('language', 32)->nullable();
                $table->string('screen_resolution', 32)->nullable();
                $table->string('viewport', 32)->nullable();
                $table->string('network_type', 32)->nullable();
                $table->text('first_referrer')->nullable();
                $table->string('first_utm_source', 120)->nullable();
                $table->string('first_utm_medium', 120)->nullable();
                $table->string('first_utm_campaign', 120)->nullable();
                $table->text('user_agent')->nullable();
                $table->unsignedInteger('visit_count')->default(1);
                $table->timestamp('first_seen_at')->nullable();
                $table->timestamp('last_seen_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('visitor_page_views')) {
            Schema::create('visitor_page_views', function (Blueprint $table) {
                $table->id();
                $table->foreignId('visitor_profile_id')->constrained('visitor_profiles')->cascadeOnDelete();
                $table->string('session_id', 100)->nullable()->index();
                $table->text('url');
                $table->string('path', 500)->index();
                $table->string('page_title', 255)->nullable();
                $table->text('referrer')->nullable();
                $table->string('utm_source', 120)->nullable()->index();
                $table->string('utm_medium', 120)->nullable();
                $table->string('utm_campaign', 120)->nullable()->index();
                $table->string('utm_term', 120)->nullable();
                $table->string('utm_content', 120)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('country', 100)->nullable();
                $table->string('device_type', 32)->nullable();
                $table->string('browser', 64)->nullable();
                $table->string('os', 64)->nullable();
                $table->string('language', 32)->nullable();
                $table->string('timezone', 64)->nullable();
                $table->string('screen_resolution', 32)->nullable();
                $table->string('viewport', 32)->nullable();
                $table->unsignedInteger('duration_seconds')->default(0);
                $table->json('metadata')->nullable();
                $table->timestamp('visited_at')->useCurrent()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_page_views');
        Schema::dropIfExists('visitor_profiles');
    }
};
