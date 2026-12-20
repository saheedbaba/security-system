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
        Schema::create('guards', function (Blueprint $table) {
            $table->id();

            $table->string('title')->nullable();

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');

            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('nationality')->default('Nigerian');

            $table->enum('sex',['male','female'])->nullable();

            $table->string('height')->nullable();
            $table->string('complexion')->nullable();

            $table->enum('marital_status',['single','married','divorced','widowed'])->nullable();

            $table->string('phone')->nullable();

            $table->text('residential_address')->nullable();
            $table->text('permanent_address')->nullable();

            $table->string('state_of_origin')->nullable();
            $table->string('lga')->nullable();

            $table->string('religion')->nullable();

            $table->string('photo')->nullable();

            $table->enum('status',['pending','vetted','approved','deployed','rejected'])->default('pending');

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('guards');
        Schema::enableForeignKeyConstraints();
    }
};
