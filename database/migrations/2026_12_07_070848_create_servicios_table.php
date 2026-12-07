<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('servicios', 'duracion_estimada')) {
            Schema::table('servicios', function (Blueprint $table) {
                $table->integer('duracion_estimada')->default(60);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('servicios', 'duracion_estimada')) {
            Schema::table('servicios', function (Blueprint $table) {
                $table->dropColumn('duracion_estimada');
            });
        }
    }
};
