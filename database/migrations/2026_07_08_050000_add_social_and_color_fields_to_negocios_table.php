<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->string('facebook_url')->nullable()->after('redes');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('tiktok_url')->nullable()->after('instagram_url');
            $table->string('twitter_url')->nullable()->after('tiktok_url');
            $table->string('youtube_url')->nullable()->after('twitter_url');
            $table->string('telegram_url')->nullable()->after('youtube_url');
            $table->string('color_secundario', 7)->default('#d97706')->after('color_hover');
        });
    }

    public function down(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->dropColumn([
                'facebook_url',
                'instagram_url',
                'tiktok_url',
                'twitter_url',
                'youtube_url',
                'telegram_url',
                'color_secundario',
            ]);
        });
    }
};
