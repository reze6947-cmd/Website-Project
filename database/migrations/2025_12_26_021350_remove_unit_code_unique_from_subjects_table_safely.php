<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Get all indexes on the subjects table
        $indexesFound = DB::select("SHOW INDEXES FROM subjects WHERE Column_name = 'unit_code' AND Non_unique = 0");

        if (!empty($indexesFound)) {
            $indexName = $indexesFound[0]->Key_name;

            // Drop the unique index
            Schema::table('subjects', function (Blueprint $table) use ($indexName) {
                $table->dropUnique($indexName);
            });
        }

        // Optional: also remove unique on 'name' if it exists
        $nameIndexes = DB::select("SHOW INDEXES FROM subjects WHERE Column_name = 'name' AND Non_unique = 0");
        if (!empty($nameIndexes)) {
            $nameIndexName = $nameIndexes[0]->Key_name;
            if ($nameIndexName !== 'PRIMARY') { // just in case
                Schema::table('subjects', function (Blueprint $table) use ($nameIndexName) {
                    $table->dropUnique($nameIndexName);
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->unique('unit_code');
            // $table->unique('name'); // uncomment if you want to restore name uniqueness too
        });
    }
};