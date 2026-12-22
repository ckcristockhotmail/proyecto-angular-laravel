<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'foto',
        'observaciones',
        'estado_relacion',
    ];

    public function movimientosEconomicos(): HasMany
    {
        return $this->hasMany(MovimientoEconomico::class);
    }

    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(
            CategoriaPersona::class,
            'persona_categoria',
            'persona_id',
            'categoria_persona_id'
        );
    }
}