<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');

            // THIS IS THE ONLY CHANGE YOU NEED
            $table->foreignId('batch_id')
                  ->nullable()           // ← THIS FIXES THE ERROR FOREVER
                  ->constrained()
                  ->onDelete('set null');

            $table->decimal('grade', 5, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'student_id', 'subject_id', 'batch_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};