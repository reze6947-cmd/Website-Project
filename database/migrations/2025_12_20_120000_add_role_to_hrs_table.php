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
        Schema::table('hrs', function (Blueprint $table) {
            // Add a nullable role column; default to 'hr' for existing/new records
            $table->string('role')->default('hr')->nullable()->after('avatar');
        });

        // Ensure existing rows get a sensible default
        DB::table('hrs')->whereNull('role')->update(['role' => 'hr']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hrs', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
