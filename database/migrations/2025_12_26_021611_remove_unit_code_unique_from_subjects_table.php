<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop unique on unit_code if exists
        $indexes = DB::select("SHOW INDEX FROM subjects WHERE Key_name = 'subjects_unit_code_unique'");
        if (!empty($indexes)) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropUnique('subjects_unit_code_unique');
            });
        }

        // Optional: drop unique on name if you have it
        $nameIndexes = DB::select("SHOW INDEX FROM subjects WHERE Key_name = 'subjects_name_unique'");
        if (!empty($nameIndexes)) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropUnique('subjects_name_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->unique('unit_code', 'subjects_unit_code_unique');
            // $table->unique('name', 'subjects_name_unique');
        });
    }
};