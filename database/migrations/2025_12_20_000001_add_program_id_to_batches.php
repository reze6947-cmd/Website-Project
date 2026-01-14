<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            if (!Schema::hasColumn('batches', 'program_id')) {
                $table->foreignId('program_id')->nullable()->after('name')->constrained('programs')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            if (Schema::hasColumn('batches', 'program_id')) {
                $table->dropForeignKeyIfExists(['program_id']);
                $table->dropColumn('program_id');
            }
        });
    }
};
