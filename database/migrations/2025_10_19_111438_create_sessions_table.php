<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();                  // Same as yours
            $table->foreignId('user_id')->nullable()->index(); // Same
            $table->string('ip_address', 45)->nullable();     // Same
            $table->text('user_agent')->nullable();           // text instead of longText (user_agent is usually short)
            $table->longText('payload');                      // Same
            $table->integer('last_activity')->index();        // Same
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};