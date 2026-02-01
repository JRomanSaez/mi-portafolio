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
        Schema::create('demos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // url|image|video
            $table->string('type')->default('url');

            $table->string('title')->nullable();
            $table->longText('description')->nullable();

            // draft|published
            $table->string('status')->default('draft');
            
            $table->string('url')->nullable();      // externa
            $table->string('file_path')->nullable();          // subida
            $table->string('mime')->nullable();               // opcional

            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demos');
    }
};
