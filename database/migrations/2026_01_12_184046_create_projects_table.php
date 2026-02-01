<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // FK + índice implícito (MySQL crea índice en foreignId)
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // slug: acceso directo por URL (detalle de proyecto)
            $table->string('slug')->unique();

            $table->string('name');
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable();

            // idea|building|beta|stable|paused
            $table->string('status')->default('building');

            // 0..100
            $table->unsignedTinyInteger('progress')->default(0);

            $table->string('project_image')->nullable();
            $table->string('version')->nullable();

            // public|private (futuro: unlisted)
            $table->string('visibility')->default('public');

            // metadata
            $table->json('contributors')->nullable();

            $table->timestamps();

            /**
             * Índices de rendimiento (pensados para listados y filtros comunes)
             *
             * - Panel privado: proyectos del usuario ordenados por fecha
             * - Público: proyectos públicos del usuario ordenados por fecha
             * - Filtros por status: planned/done/building...
             */
            $table->index(['user_id', 'created_at'], 'projects_user_created_idx');
            $table->index(['user_id', 'visibility', 'created_at'], 'projects_user_visibility_created_idx');
            $table->index(['user_id', 'status', 'created_at'], 'projects_user_status_created_idx');

            // Útil si filtras globalmente por visibilidad/status (listados globales / admin)
            $table->index(['visibility', 'created_at'], 'projects_visibility_created_idx');
            $table->index(['status', 'created_at'], 'projects_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
