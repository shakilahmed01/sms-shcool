<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('fee_type_id')->constrained('fee_types')->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->unsignedTinyInteger('due_day')->nullable();
            $table->timestamps();

            $table->unique(
                ['academic_session_id', 'class_id', 'fee_type_id'],
                'fee_structures_unique',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
