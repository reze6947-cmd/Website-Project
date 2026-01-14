<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table for uploaded Excel files
        Schema::create('acc_uploaded_files', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('original_name');
            $table->string('batch_name')->nullable();
            $table->integer('student_count')->default(0);
            $table->integer('payment_count')->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            // Add archive columns
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();

            $table->timestamps();
        });

        // Table for students
        Schema::create('acc_students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique();
            $table->integer('student_number');
            $table->string('name');
            $table->string('batch');
            $table->string('batch_schedule')->nullable();
            $table->string('vc_info')->nullable();
            // Add archive columns HERE
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            
            $table->foreignId('uploaded_file_id')->constrained('acc_uploaded_files')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['batch', 'name']);
        });

        // Table for payment types configuration
        Schema::create('acc_payment_types', function (Blueprint $table) {
            $table->id();
            $table->string('payment_key')->unique();
            $table->string('label');
            $table->string('due_date')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_custom')->default(false);
            $table->boolean('is_misc_fee')->default(false);
            // Add archive columns
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        // Table for payments
        Schema::create('acc_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('acc_students')->onDelete('cascade');
            $table->string('payment_type');
            $table->string('payment_key');
            $table->decimal('amount', 10, 2);
            $table->string('or_number')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('due_date')->nullable();
            $table->boolean('is_misc_fee')->default(false);
            $table->text('notes')->nullable();
            // Add archive columns HERE
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            
            $table->foreignId('uploaded_file_id')->constrained('acc_uploaded_files')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['payment_key', 'payment_date']);
            $table->index('or_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acc_payments');
        Schema::dropIfExists('acc_students');
        Schema::dropIfExists('acc_payment_types');
        Schema::dropIfExists('acc_uploaded_files');
    }
};