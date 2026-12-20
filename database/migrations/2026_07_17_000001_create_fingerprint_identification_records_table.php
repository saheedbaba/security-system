<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fingerprint_identification_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guard_id')->nullable()->constrained('guards')->nullOnDelete();
            $table->foreignId('identified_guard_id')->nullable()->constrained('guards')->nullOnDelete();
            $table->foreignId('scope_site_id')->nullable()->constrained('client_sites')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('method', 32);
            $table->boolean('success')->default(true);
            $table->double('score')->nullable();
            $table->double('threshold')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['method', 'success']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fingerprint_identification_records');
    }
};
