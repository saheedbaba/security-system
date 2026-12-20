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
        Schema::create('guard_employments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('guard_id')->constrained()->cascadeOnDelete();

            $table->string('job_title')->nullable();
            $table->string('employer_name')->nullable();
            $table->text('employer_address')->nullable();

            $table->date('date_from')->nullable();
            $table->date('date_to')->nullable();

            $table->text('reason_for_leaving')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guard_employments');
    }
};
