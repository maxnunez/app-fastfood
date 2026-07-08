<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_diario', function (Blueprint $table) {
            $table->bigIncrements('id_menu_diario');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->cascadeOnDelete();
            $table->date('fecha');
            $table->integer('cantidad_inicial')->default(0);
            $table->integer('cantidad_vendida')->default(0);
            $table->unique(['id_producto', 'fecha']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_diario');
    }
};
