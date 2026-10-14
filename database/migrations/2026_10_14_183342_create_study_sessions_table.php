<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 100);
            $table->text('notes')->nullable();
            $table->unsignedSmallInteger('planned_study_minutes');
            $table->unsignedSmallInteger('planned_break_minutes');
            $table->unsignedTinyInteger('planned_repetitions');
            $table->unsignedTinyInteger('completed_repetitions');
            $table->unsignedInteger('study_seconds');
            $table->unsignedInteger('focus_seconds');
            $table->unsignedTinyInteger('focus_percent'); // dihitung ulang di server
            $table->unsignedSmallInteger('drowsy_count')->default(0);
            $table->unsignedSmallInteger('face_covered_count')->default(0);
            $table->unsignedSmallInteger('face_lost_count')->default(0);
            $table->string('end_reason', 30);
            $table->timestamp('started_at');
            $table->timestamp('ended_at');
            $table->timestamps();

            $table->index(['user_id', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
