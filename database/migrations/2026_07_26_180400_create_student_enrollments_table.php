<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('section_id')->constrained()->restrictOnDelete();
            $table->string('roll_no');
            $table->string('status');
            $table->timestamps();

            $table->unique(['student_id', 'academic_session_id']);
            $table->unique(['academic_session_id', 'class_id', 'section_id', 'roll_no'], 'enrollment_roll_unique');
            $table->index(
                ['academic_session_id', 'class_id', 'section_id'],
                'enrollment_session_class_section_index'
            );
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
