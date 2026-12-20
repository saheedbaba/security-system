<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guard_backgrounds', function (Blueprint $table) {

            $table->id();

            $table->foreignId('guard_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->boolean('has_conviction')->default(false);

            $table->text('offence_details')->nullable();
            $table->text('sentence')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guard_backgrounds');
    }
};