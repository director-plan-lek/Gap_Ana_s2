<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gap_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requirement_id')->constrained()->cascadeOnDelete();
            $table->text('current_status')->nullable();
            $table->text('gap_description')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('action_plan')->nullable();
            $table->string('responsible_person')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->unique(['assessment_id', 'requirement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gap_details');
    }
};
