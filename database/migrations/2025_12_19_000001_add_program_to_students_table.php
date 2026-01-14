<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Safely add the 'program' column whether or not 'student_no' exists yet (some installs add student_no in a separate migration).
        Schema::table('students', function (Blueprint $table) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'student_no')) {
                $table->string('program')->nullable()->after('student_no')->comment('Program / qualification (e.g., CAREGIVING NC II)');
            } else {
                $table->string('program')->nullable()->comment('Program / qualification (e.g., CAREGIVING NC II)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('program');
        });
    }
};
