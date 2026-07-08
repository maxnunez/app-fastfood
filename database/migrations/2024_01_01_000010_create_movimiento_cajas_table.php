<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimiento_cajas', function (Blueprint $table) {
            $table->bigIncrements('id_movimiento');
            $table->foreignId('id_caja')->constrained('cajas', 'id_caja')->cascadeOnDelete();
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->nullable();
            $table->string('tipo', 20);
            $table->decimal('monto', 12, 2);
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_hora')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimiento_cajas');
    }
};
