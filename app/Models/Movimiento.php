<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimiento extends Model
{
    protected $fillable = [
        'numero',
        'fecha',
        'importe',
        'saldo_parcial',
        'concepto',
        'cuenta_id'
    ];

    public function cuenta() : BelongsTo {
        return $this->belongsTo(Cuenta::class);
    }
}
