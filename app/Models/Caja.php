<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_caja';

    protected $fillable = [
        'operador', 'monto_inicial', 'total_ingresos', 'total_egresos',
        'fecha_apertura', 'fecha_cierre', 'monto_cierre', 'observaciones',
    ];

    protected $casts = [
        'monto_inicial' => 'decimal:2',
        'total_ingresos' => 'decimal:2',
        'total_egresos' => 'decimal:2',
        'monto_cierre' => 'decimal:2',
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime',
    ];

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_caja', 'id_caja');
    }

    public function movimientosCaja(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'id_caja', 'id_caja');
    }

    public function gananciaNeta(): Attribute
    {
        return Attribute::get(fn () => $this->total_ingresos - $this->total_egresos);
    }

    public function scopeAbierta($query)
    {
        return $query->whereNull('fecha_cierre');
    }
}
