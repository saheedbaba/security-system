<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('guards') && Schema::hasColumn('guards', 'fingerprint_template')) {
            DB::statement('ALTER TABLE `guards` MODIFY `fingerprint_template` LONGTEXT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('guards') && Schema::hasColumn('guards', 'fingerprint_template')) {
            DB::statement('ALTER TABLE `guards` MODIFY `fingerprint_template` TEXT NULL');
        }
    }
};
