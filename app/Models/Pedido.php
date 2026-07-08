<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pedido';

    protected $fillable = [
        'id_caja', 'id_usuario', 'tipo_servicio', 'id_cliente', 'id_mesa',
        'fecha_pedido', 'hora_reserva', 'hora_estimada_entrega', 'estado', 'total', 'notas',
    ];

    protected $casts = [
        'fecha_pedido' => 'datetime',
        'hora_reserva' => 'datetime',
        'hora_estimada_entrega' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'id_caja', 'id_caja');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class, 'id_mesa', 'id_mesa');
    }

    public function detallePedidos(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'id_pedido', 'id_pedido');
    }

    public function movimientosCaja(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'id_pedido', 'id_pedido');
    }

    public function scopePendientePago($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeParaCocina($query)
    {
        return $query->whereIn('estado', ['pagado', 'en_preparacion']);
    }
}
