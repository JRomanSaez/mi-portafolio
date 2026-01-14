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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable();

            // idea|building|beta|stable|paused
            $table->string('status')->default('building');

            // 0..100 (puedes cambiar a cálculo por áreas después)
            $table->unsignedTinyInteger('progress')->default(0);

            $table->string('project_image')->nullable();
            $table->string('version')->nullable();

            // public|private (puedes añadir unlisted luego)
            $table->string('visibility')->default('public');

            // Lista de emails/nombres: ["a@b.com","Juan"]
            $table->json('contributors')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
