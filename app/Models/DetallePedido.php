<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePedido extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_detalle';

    protected $fillable = ['id_pedido', 'id_menu_diario', 'id_subopcion', 'cantidad', 'precio_unitario'];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }

    public function menuDiario(): BelongsTo
    {
        return $this->belongsTo(MenuDiario::class, 'id_menu_diario', 'id_menu_diario');
    }

    public function subopcion(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_subopcion', 'id_producto');
    }
}
