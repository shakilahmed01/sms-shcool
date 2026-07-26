<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('student_enrollments')->cascadeOnDelete();
            $table->date('date');
            $table->string('status');
            $table->foreignId('marked_by')->constrained('users')->restrictOnDelete();
            $table->string('remarks')->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'date']);
            $table->index(['date', 'status']);
            $table->index('marked_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
