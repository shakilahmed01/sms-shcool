<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
            $table->string('day_of_week');
            $table->foreignId('period_id')->constrained('periods')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->string('room')->nullable();
            $table->timestamps();

            $table->unique(
                ['academic_session_id', 'class_id', 'section_id', 'day_of_week', 'period_id'],
                'timetables_class_slot_unique',
            );
            $table->unique(
                ['academic_session_id', 'teacher_id', 'day_of_week', 'period_id'],
                'timetables_teacher_slot_unique',
            );
            $table->index(['academic_session_id', 'class_id', 'section_id']);
            $table->index(['day_of_week', 'period_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
