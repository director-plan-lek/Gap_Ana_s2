<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year');
            $table->enum('status', ['draft', 'submitted', 'committee_review', 'request_info', 'resubmitted', 'approved', 'closed'])->default('draft');
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->json('snapshot_version')->nullable();
            $table->timestamps();
            $table->unique(['program_id', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
