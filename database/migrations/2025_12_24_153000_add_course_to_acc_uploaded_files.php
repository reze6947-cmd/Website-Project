<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('acc_uploaded_files', function (Blueprint $table) {
            if (!Schema::hasColumn('acc_uploaded_files', 'course')) {
                $table->string('course')->nullable()->after('original_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('acc_uploaded_files', function (Blueprint $table) {
            if (Schema::hasColumn('acc_uploaded_files', 'course')) {
                $table->dropColumn('course');
            }
        });
    }
};
