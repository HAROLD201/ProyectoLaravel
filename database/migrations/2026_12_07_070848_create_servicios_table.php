<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('servicios')) {
            Schema::create('servicios', function (Blueprint $table) {
                $table->id();
                $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
                $table->string('nombre');
                $table->text('descripcion')->nullable();
                $table->decimal('precio', 10, 2)->default(0);
                $table->string('imagen')->nullable();
                $table->integer('duracion_estimada')->default(60);
                $table->string('estado')->default('activo');
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('servicios', 'duracion_estimada')) {
            Schema::table('servicios', function (Blueprint $table) {
                $table->integer('duracion_estimada')->default(60);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};