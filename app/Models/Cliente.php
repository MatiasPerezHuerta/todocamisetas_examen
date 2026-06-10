<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cliente extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'nombre_comercial',
        'rut_comercial',
        'direccion',
        'categoria',
        'contacto_nombre',
        'contacto_email',
        'contacto_telefono',
        'porcentaje_oferta',
        'activo',
    ];

    protected $casts = [
        'porcentaje_oferta' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function camisetas(): BelongsToMany
    {
        return $this->belongsToMany(Camiseta::class, 'camiseta_cliente')->withTimestamps();
    }
}
