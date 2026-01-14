<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Step 1: Get all indexes on the subjects table
        $indexesFound = DB::select("SHOW INDEXES FROM subjects WHERE Column_name = 'unit_code' AND Non_unique = 0");

        if (!empty($indexesFound)) {
            $indexName = $indexesFound[0]->Key_name;

            if ($indexName !== 'unit_code') { // 'unit_code' would be primary key
                DB::statement("ALTER TABLE subjects DROP INDEX `$indexName`");
            }
        }

        // Optional: Ensure the column allows duplicates
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('unit_code')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('unit_code')->unique()->nullable()->change();
        });
    }
};