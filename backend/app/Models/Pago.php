<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $fillable = [
        'movimiento_economico_id',
        'monto',
        'fecha',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha' => 'date',
        ];
    }

    public function movimientoEconomico(): BelongsTo
    {
        return $this->belongsTo(MovimientoEconomico::class);
    }
}