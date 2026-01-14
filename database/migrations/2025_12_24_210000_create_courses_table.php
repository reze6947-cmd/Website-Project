<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // In your migration file
Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('parent_course')->nullable(); // For grouping similar courses
    $table->boolean('is_active')->default(true);
    $table->text('description')->nullable();
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
