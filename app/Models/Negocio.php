<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Negocio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'direccion', 'telefono', 'email',
        'logo', 'horario', 'descripcion',
        'admin_path', 'color_primario', 'color_secundario', 'tema_oscuro',
        'color_hover', 'redes', 'whatsapp', 'favicon',
        'sistema_bloqueado', 'mensaje_bloqueo',
        'facebook_url', 'instagram_url', 'tiktok_url',
        'twitter_url', 'youtube_url', 'telegram_url',
    ];

    protected $casts = [
        'redes' => 'array',
        'tema_oscuro' => 'boolean',
        'sistema_bloqueado' => 'boolean',
    ];
}
