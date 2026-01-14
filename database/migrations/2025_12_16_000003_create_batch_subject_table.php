<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batch_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['batch_id','subject_id']);
        });

        // Migrate existing subject_id from batches into pivot
        if (Schema::hasTable('batches')) {
            $rows = DB::table('batches')->whereNotNull('subject_id')->get(['id','subject_id']);
            foreach ($rows as $r) {
                $exists = DB::table('batch_subject')->where('batch_id', $r->id)->where('subject_id', $r->subject_id)->exists();
                if (! $exists) {
                    DB::table('batch_subject')->insert([
                        'batch_id' => $r->id,
                        'subject_id' => $r->subject_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Drop foreign key and column from batches (if exists)
            Schema::table('batches', function (Blueprint $table) {
                if (Schema::hasColumn('batches', 'subject_id')) {
                    // Attempt to drop foreign key safely; if it doesn't exist, ignore the error
                    try {
                        $table->dropForeign(['subject_id']);
                    } catch (\Exception $e) {
                        // foreign key might not exist; ignore
                    }

                    // Then drop the column
                    $table->dropColumn('subject_id');
                }
            });
        }
    }

    public function down(): void
    {
        // Add back subject_id column (nullable) and restore single-subject data from pivot (first relation)
        Schema::table('batches', function (Blueprint $table) {
            if (!Schema::hasColumn('batches', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable()->after('name');
            }
        });

        // Copy first association from pivot back to batches
        if (Schema::hasTable('batch_subject')) {
            $groups = DB::table('batch_subject')->select('batch_id', 'subject_id')->orderBy('id')->get();
            $seen = [];
            foreach ($groups as $g) {
                if (!isset($seen[$g->batch_id])) {
                    DB::table('batches')->where('id', $g->batch_id)->update(['subject_id' => $g->subject_id]);
                    $seen[$g->batch_id] = true;
                }
            }
        }

        Schema::dropIfExists('batch_subject');
    }
};
