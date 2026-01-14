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
        Schema::create('project_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // Ej: "infra", "architecture", "system"
            $table->string('key');

            $table->string('title')->nullable();

            // Normalmente markdown, pero dejamos flexibilidad
            $table->string('format')->default('markdown');

            $table->longText('content')->nullable();

            $table->unsignedTinyInteger('order')->default(0);

            $table->timestamps();

            $table->unique(['project_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_sections');
    }
};
