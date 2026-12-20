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

            $table->enum('status', [
                'pending_resume',
                'resumed',
                'abandoned',
                'completed'
            ])->default('pending_resume');

            $table->timestamp('resumed_at')->nullable();

            $table->timestamp('abandoned_at')->nullable();

            $table->text('abandonment_reason')->nullable();

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guard_deployments', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('resumed_at');
            $table->dropColumn('abandoned_at');
            $table->dropColumn('abandonment_reason');
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn('confirmed_by');
        });
    }
};
