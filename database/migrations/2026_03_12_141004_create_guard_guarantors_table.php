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
        Schema::create('guard_guarantors', function (Blueprint $table) {

            $table->id();

            $table->foreignId('guard_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->string('sex')->nullable();
            $table->string('marital_status')->nullable();

            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->string('state')->nullable();
            $table->string('lga')->nullable();

            $table->text('residential_address')->nullable();
            $table->text('permanent_address')->nullable();

            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('employer_phone')->nullable();

            $table->string('id_type')->nullable();
            $table->string('id_file')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guard_guarantors');
    }
};
