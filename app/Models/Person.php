<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $table = 'people';

    protected $fillable = [
        'full_name',
        'position',
        'phone',
        'email',
    ];

    public function materialResponsibleEquipments(): HasMany
    {
        return $this->hasMany(Asset::class, 'material_responsible_person_id');
    }
}
