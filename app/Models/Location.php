<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'building',
        'room',
        'cabinet',
        'description',
    ];

    public function equipments(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function getTitleAttribute(): string
    {
        return trim(collect([
            $this->building,
            $this->room,
            $this->cabinet ? 'каб. ' . $this->cabinet : null,
        ])->filter()->implode(', '));
    }
}
