<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paquete extends Model
{
    protected $guarded = [];

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }
}
