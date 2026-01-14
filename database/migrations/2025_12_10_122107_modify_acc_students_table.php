<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('acc_students', function (Blueprint $table) {
            // Remove the unique constraint from student_code
            $table->dropUnique('acc_students_student_code_unique');
            
            // Add composite unique key for batch + student_number
            $table->unique(['batch', 'student_number'], 'unique_batch_student');
            
            // Make student_code nullable or remove it
            $table->string('student_code')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('acc_students', function (Blueprint $table) {
            $table->dropUnique('unique_batch_student');
            $table->string('student_code')->nullable(false)->change();
            $table->unique('student_code');
        });
    }
};