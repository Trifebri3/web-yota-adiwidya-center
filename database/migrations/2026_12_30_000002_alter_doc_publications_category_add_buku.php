<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('doc_publications') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `doc_publications` MODIFY `category` VARCHAR(50) NOT NULL DEFAULT 'buku'");
        }
    }

    public function down(): void
    {
        // Keep VARCHAR(50) to avoid truncating 'buku' rows
    }
};
