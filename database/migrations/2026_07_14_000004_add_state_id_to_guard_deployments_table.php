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
        Schema::table('guard_deployments', function (Blueprint $table) {
            $table->foreignId('state_id')->nullable()->after('is_cover')->constrained('states')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guard_deployments', function (Blueprint $table) {
            $table->dropForeignIdFor('states');
            $table->dropColumn('state_id');
        });
    }
};
