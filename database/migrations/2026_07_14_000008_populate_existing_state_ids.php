<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Set default state for existing records (Lagos - usually state_id = 1)
        // Adjust if needed based on your states table
        $defaultStateId = DB::table('states')->where('name', 'Lagos')->first()?->id ?? 1;

        DB::table('users')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('guards')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('clients')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('guard_deployments')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('guard_vettings')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('surveys')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
        DB::table('contracts')->whereNull('state_id')->update(['state_id' => $defaultStateId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->update(['state_id' => null]);
        DB::table('guards')->update(['state_id' => null]);
        DB::table('clients')->update(['state_id' => null]);
        DB::table('guard_deployments')->update(['state_id' => null]);
        DB::table('guard_vettings')->update(['state_id' => null]);
        DB::table('surveys')->update(['state_id' => null]);
        DB::table('contracts')->update(['state_id' => null]);
    }
};
