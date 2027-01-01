<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scientific_download_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scientific_article_id')->index();
            $table->string('email', 190)->index();
            $table->string('name', 120)->nullable();
            $table->string('institution', 160)->nullable();
            $table->string('lang', 5)->default('id');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scientific_download_logs');
    }
};
