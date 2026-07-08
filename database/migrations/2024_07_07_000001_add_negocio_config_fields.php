<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->string('admin_path', 50)->default('admin');
            $table->string('color_primario', 7)->default('#059669');
            $table->boolean('tema_oscuro')->default(true);
            $table->string('color_hover', 7)->default('#047857');
            $table->json('redes')->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->text('favicon')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->dropColumn([
                'admin_path',
                'color_primario',
                'tema_oscuro',
                'color_hover',
                'redes',
                'whatsapp',
                'favicon',
            ]);
        });
    }
};
