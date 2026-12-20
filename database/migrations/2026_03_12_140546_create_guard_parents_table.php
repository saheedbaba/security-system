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
        Schema::create('guard_parents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guard_id')->constrained()->cascadeOnDelete();

            $table->string('father_name')->nullable();
            $table->string('father_nationality')->nullable();
            $table->string('father_state')->nullable();
            $table->string('father_lga')->nullable();
            $table->string('father_occupation')->nullable();
            $table->string('father_phone')->nullable();
            $table->text('father_address')->nullable();

            $table->string('mother_name')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guard_parents');
    }
};
