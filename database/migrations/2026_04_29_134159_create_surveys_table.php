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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_site_id')->nullable()->constrained()->nullOnDelete();

            $table->string('client_name'); // snapshot
            $table->text('location_address');
            $table->string('facility_type')->nullable();
            $table->string('conducted_by');
            $table->dateTime('survey_datetime');

            $table->text('other_notes')->nullable();
            $table->string('approved_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
