
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('detalle_pedidos');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('productos');
    }

    public function down(): void
    {
        throw new RuntimeException(
            'Esta migración no se puede revertir automáticamente. Restaura el respaldo de la base de datos.'
        );
    }
};
