<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_subopciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->cascadeOnDelete();
            $table->foreignId('id_subproducto')->constrained('productos', 'id_producto')->cascadeOnDelete();
            $table->boolean('obligatorio')->default(true);
            $table->timestamps();

            $table->unique(['id_producto', 'id_subproducto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_subopciones');
    }
};
