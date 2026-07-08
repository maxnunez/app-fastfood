<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuDiario extends Model
{
    use HasFactory;

    protected $table = 'menu_diario';

    protected $primaryKey = 'id_menu_diario';

    protected $fillable = ['id_producto', 'fecha', 'cantidad_inicial', 'cantidad_vendida', 'orden'];

    protected $casts = [
        'fecha' => 'date',
        'cantidad_inicial' => 'integer',
        'cantidad_vendida' => 'integer',
        'orden' => 'integer',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function detallePedidos(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'id_menu_diario', 'id_menu_diario');
    }

    public function disponible(): Attribute
    {
        return Attribute::get(fn () => $this->cantidad_inicial - $this->cantidad_vendida);
    }
}
