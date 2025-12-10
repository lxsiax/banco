<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Cliente extends Model
{
    protected $fillable = [
        'dni',
        'nombre',
        'apellidos',
        'telefono'
    ];

    public function cuentas(): hasMany {
        return $this->hasMany(Cuenta::class);
    }
}
