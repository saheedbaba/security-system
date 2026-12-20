<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guard_vettings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('guard_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->boolean('application_complete')->default(false);
            $table->boolean('guarantor_complete')->default(false);

            $table->boolean('applicant_verified')->default(false);
            $table->boolean('guarantor_verified')->default(false);

            $table->text('vetting_comment')->nullable();

            $table->date('verification_date')->nullable();
            $table->time('verification_time')->nullable();

            $table->unsignedBigInteger('vetting_officer_id')->nullable();

            $table->enum('recommendation', ['recommended', 'preliminary_recommendation', 'not_recommended'])->nullable();

            $table->date('deployment_date')->nullable();
            $table->string('deployment_location')->nullable();

            $table->text('manager_comment')->nullable();

            $table->unsignedBigInteger('manager_id')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guard_vettings');
    }
};