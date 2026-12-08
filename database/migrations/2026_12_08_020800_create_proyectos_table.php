
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->restrictOnDelete();

            $table->foreignId('paquete_id')
                ->nullable()
                ->constrained('paquetes')
                ->nullOnDelete();

            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->decimal('area', 10, 2)->nullable();
            $table->decimal('presupuesto', 12, 2)->default(0);
            $table->string('estado', 30)->default('pendiente')->change();
        });
    }

    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropForeign(['cliente_id']);
            $table->dropForeign(['paquete_id']);

            $table->dropColumn([
                'cliente_id',
                'paquete_id',
                'fecha_inicio',
                'fecha_fin',
                'area',
                'presupuesto',
            ]);

            $table->enum('estado', ['publicado', 'oculto'])
                ->default('publicado')
                ->change();
        });
    }
};
