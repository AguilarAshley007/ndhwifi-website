<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zona extends Model
{
    protected $guarded = [];

    public function paquetes(): HasMany
    {
        return $this->hasMany(Paquete::class)->orderBy('posicion')->orderBy('id');
    }
}
