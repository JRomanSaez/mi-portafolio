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
        Schema::create('features', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->longText('description')->nullable();

            // planned|building|done
            $table->string('status')->default('planned');

            // ["checkout","admin","catalog"]
            $table->json('modules')->nullable();

            // Ejemplo: URL demo o texto
            $table->string('example_url')->nullable();

            // Impacto: "reduce fricción", "mejora conversión"
            $table->string('impact')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->unsignedTinyInteger('order')->default(0);

            // Relación futura opcional (descomenta si quieres desde ya)
            // $table->foreignId('milestone_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'is_featured']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
