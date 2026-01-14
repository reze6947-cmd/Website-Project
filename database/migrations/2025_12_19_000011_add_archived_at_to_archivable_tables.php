<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['subjects', 'batches', 'teachers', 'students', 'programs'];
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'archived_at')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->timestamp('archived_at')->nullable()->after('archived');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['subjects', 'batches', 'teachers', 'students', 'programs'];
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'archived_at')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->dropColumn('archived_at');
                });
            }
        }
    }
};