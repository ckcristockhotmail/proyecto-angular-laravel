<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonaCategoria extends Model
{
    protected $table = 'persona_categoria';

    protected $fillable = [
        'persona_id',
        'categoria_persona_id',
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            CategoriaPersona::class,
            'categoria_persona_id'
        );
    }
}