<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MovimientoEconomico extends Model
{
    protected $table = 'movimientos_economicos';

    protected $fillable = [
        'persona_id',
        'tipo',
        'concepto',
        'monto',
        'saldo',
        'estado',
        'fecha',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'saldo' => 'decimal:2',
            'fecha' => 'date',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }
}