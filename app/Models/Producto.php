<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_producto';

    protected $fillable = ['id_categoria', 'nombre', 'descripcion', 'imagen', 'precio', 'activo'];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function menusDiario(): HasMany
    {
        return $this->hasMany(MenuDiario::class, 'id_producto', 'id_producto');
    }

    public function subopciones(): HasMany
    {
        return $this->hasMany(ProductoSubopcion::class, 'id_producto', 'id_producto');
    }

    public function esSubopcionDe(): HasMany
    {
        return $this->hasMany(ProductoSubopcion::class, 'id_subproducto', 'id_producto');
    }
}
