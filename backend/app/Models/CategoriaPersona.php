<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CategoriaPersona extends Model
{
    protected $table = 'categorias_personas';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function personas(): BelongsToMany
    {
        return $this->belongsToMany(
            Persona::class,
            'persona_categoria',
            'categoria_persona_id',
            'persona_id'
        );
    }
}