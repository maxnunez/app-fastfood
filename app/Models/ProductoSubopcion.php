<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoSubopcion extends Model
{
    use HasFactory;

    protected $table = 'producto_subopciones';

    protected $fillable = ['id_producto', 'id_subproducto', 'obligatorio'];

    protected $casts = [
        'obligatorio' => 'boolean',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function subproducto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_subproducto', 'id_producto');
    }
}
