<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalle_pedidos', function (Blueprint $table) {
            $table->foreignId('id_subopcion')
                ->nullable()
                ->after('id_menu_diario')
                ->constrained('productos', 'id_producto')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('detalle_pedidos', function (Blueprint $table) {
            $table->dropForeign(['id_subopcion']);
            $table->dropColumn('id_subopcion');
        });
    }
};
