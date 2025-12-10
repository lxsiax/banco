<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cuenta extends Model
{
    protected $fillable = [
        'numero',
        'cliente_id',
    ];

    public function cliente() : BelongsTo {
        return $this->belongsTo(Cliente::class);
    }

    public function movimientos() : HasMany {
        return $this->hasMany(Movimiento::class);
    }
}
