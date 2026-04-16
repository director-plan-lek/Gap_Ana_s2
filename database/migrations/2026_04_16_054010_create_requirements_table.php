<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('description');
            $table->unsignedTinyInteger('sort_order');
            $table->timestamps();
            $table->unique(['criterion_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};
