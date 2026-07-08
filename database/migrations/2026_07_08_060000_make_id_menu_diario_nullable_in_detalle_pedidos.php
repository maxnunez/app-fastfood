<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalle_pedidos', function (Blueprint $table) {
            $table->dropForeign(['id_menu_diario']);
            $table->unsignedBigInteger('id_menu_diario')->nullable()->change();
            $table->foreign('id_menu_diario')
                ->references('id_menu_diario')
                ->on('menu_diario')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('detalle_pedidos', function (Blueprint $table) {
            $table->dropForeign(['id_menu_diario']);
            $table->unsignedBigInteger('id_menu_diario')->nullable(false)->change();
            $table->foreign('id_menu_diario')
                ->references('id_menu_diario')
                ->on('menu_diario');
        });
    }
};
