<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Debate de las preguntas abiertas: respuestas de usuarios y la respuesta que el dueño da por buena al resolver.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('open_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();

            $table->index(['open_question_id', 'created_at']);
        });

        Schema::table('open_questions', function (Blueprint $table) {
            $table->foreignId('resolved_reply_id')->nullable()->after('status')
                ->constrained('question_replies')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable()->after('resolved_reply_id');
        });
    }

    public function down(): void
    {
        Schema::table('open_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resolved_reply_id');
            $table->dropColumn('resolved_at');
        });
        Schema::dropIfExists('question_replies');
    }
};
