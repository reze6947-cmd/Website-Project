<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('acc_uploaded_files', function (Blueprint $table) {
            if (!Schema::hasColumn('acc_uploaded_files', 'payment_due_map')) {
                $table->json('payment_due_map')->nullable()->after('total_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('acc_uploaded_files', function (Blueprint $table) {
            if (Schema::hasColumn('acc_uploaded_files', 'payment_due_map')) {
                $table->dropColumn('payment_due_map');
            }
        });
    }
};
