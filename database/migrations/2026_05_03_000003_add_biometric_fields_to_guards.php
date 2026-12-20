<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('guards', function (Blueprint $table) {
            if (!Schema::hasColumn('guards', 'fingerprint_template')) {
                $table->longText('fingerprint_template')->nullable();
            }
            if (!Schema::hasColumn('guards', 'fingerprint_device')) {
                $table->string('fingerprint_device')->nullable();
            }
            if (!Schema::hasColumn('guards', 'fingerprint_image')) {
                $table->string('fingerprint_image')->nullable();
            }
            if (!Schema::hasColumn('guards', 'fingerprint_captured_at')) {
                $table->timestamp('fingerprint_captured_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guards', function (Blueprint $table) {
            $table->dropColumn([
                'fingerprint_template',
                'fingerprint_device',
                'fingerprint_image',
                'fingerprint_captured_at',
            ]);
        });
    }
};
