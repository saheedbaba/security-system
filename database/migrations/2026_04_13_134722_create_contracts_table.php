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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            // Agreement details
            $table->string('contract_number')->unique()->nullable();
            $table->date('mou_date')->nullable();
            $table->date('deployment_date')->nullable();

            // Financials
            $table->decimal('total_contract_amount', 15, 2)->default(0);

            // Deployment
            $table->integer('day_shift')->default(0);
            $table->integer('night_shift')->default(0);
            $table->integer('total_personnel')->default(0);

            // Status (VERY IMPORTANT)
            $table->enum('status', ['pending', 'active', 'completed', 'terminated'])
                ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
