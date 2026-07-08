<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->boolean('sistema_bloqueado')->default(false)->after('tema_oscuro');
            $table->text('mensaje_bloqueo')->nullable()->after('sistema_bloqueado');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_master')->default(false)->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->dropColumn(['sistema_bloqueado', 'mensaje_bloqueo']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_master');
        });
    }
};
