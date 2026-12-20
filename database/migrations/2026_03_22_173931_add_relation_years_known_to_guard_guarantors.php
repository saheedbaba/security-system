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
        Schema::table('guard_guarantors', function (Blueprint $table) {
            $table->string('relationship')->nullable()->after('occupation');
            $table->string('years_known')->nullable()->after('occupation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guard_guarantors', function (Blueprint $table) {
            $table->dropColumn(['relationship', 'years_known']);
        });
    }
};
