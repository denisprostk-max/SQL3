<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manufacturer extends Model
{
    protected $fillable = [
        'name',
        'website',
        'notes',
    ];

    public function equipments(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }
}
