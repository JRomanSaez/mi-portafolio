<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_project_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('base_limit')->default(3);
            $table->unsignedInteger('manual_bonus')->default(0);
            $table->unsignedInteger('purchased_bonus')->default(0);
            $table->unsignedInteger('subscription_bonus')->default(0);
            $table->timestamp('unlimited_until')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_project_quotas');
    }
};
