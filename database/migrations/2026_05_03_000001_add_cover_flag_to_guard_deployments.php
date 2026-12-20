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
            $table->boolean('is_cover')->default(false)->after('client_site_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guard_deployments', function (Blueprint $table) {
            $table->dropColumn('is_cover');
        });
    }
};
