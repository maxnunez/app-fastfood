<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->bigIncrements('id_pedido');
            $table->foreignId('id_caja')->constrained('cajas', 'id_caja')->nullable();
            $table->foreignId('id_usuario')->constrained('users')->nullable();
            $table->string('tipo_servicio', 20);
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente')->nullable();
            $table->foreignId('id_mesa')->constrained('mesas', 'id_mesa')->nullable();
            $table->dateTime('fecha_pedido')->useCurrent();
            $table->dateTime('hora_reserva')->nullable();
            $table->dateTime('hora_estimada_entrega')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->decimal('total', 12, 2)->default(0);
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
