<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_mesa';

    protected $fillable = ['numero', 'capacidad', 'estado'];

    protected $casts = [
        'capacidad' => 'integer',
    ];

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_mesa', 'id_mesa');
    }
}
