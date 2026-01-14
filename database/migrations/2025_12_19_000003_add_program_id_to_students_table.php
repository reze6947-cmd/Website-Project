<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'program_id')) {
                // Add nullable FK to programs; keep existing 'program' string for compatibility
                // Use ->after('student_no') only when the column exists to avoid migration failures on fresh installs
                if (Schema::hasColumn('students', 'student_no')) {
                    $table->foreignId('program_id')->nullable()->after('student_no')->constrained('programs')->nullOnDelete();
                } else {
                    $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'program_id')) {
                $table->dropForeign(['program_id']);
                $table->dropColumn('program_id');
            }
        });
    }
};