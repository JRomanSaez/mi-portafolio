<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Doble confirmación de suscripciones: solo reciben avisos quienes pulsan el enlace del correo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_subscribers', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable()->after('unsubscribe_token');
            $table->timestamp('confirmation_sent_at')->nullable()->after('confirmed_at');
        });

        // Las altas anteriores ya recibían avisos: se conservan como confirmadas para no perderlas.
        DB::table('project_subscribers')->update(['confirmed_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('project_subscribers', function (Blueprint $table) {
            $table->dropColumn(['confirmed_at', 'confirmation_sent_at']);
        });
    }
};
