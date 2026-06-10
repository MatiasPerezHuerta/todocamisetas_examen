<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Camiseta extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'precio_oferta',
        'stock',
        'detalles',
        'codigo_producto',
        'activo',
    ];

    protected $casts = [
        'precio' => 'integer',
        'precio_oferta' => 'integer',
        'stock' => 'integer',
        'activo' => 'boolean',
    ];

    public function tallas(): BelongsToMany
    {
        return $this->belongsToMany(Talla::class, 'camiseta_talla')->withTimestamps();
    }

    public function clientes(): BelongsToMany
    {
        return $this->belongsToMany(Cliente::class, 'camiseta_cliente')->withTimestamps();
    }

    public function precioFinalPara(?Cliente $cliente): int
    {
        if ($cliente?->categoria === 'Preferencial' && $this->precio_oferta !== null) {
            return $this->precio_oferta;
        }

        return $this->precio;
    }

    public function conPrecioFinal(?Cliente $cliente): array
    {
        return array_merge($this->loadMissing('tallas')->toArray(), [
            'precio_final' => $this->precioFinalPara($cliente),
            'cliente_consultado' => $cliente?->only(['id', 'nombre_comercial', 'categoria', 'porcentaje_oferta']),
        ]);
    }
}
