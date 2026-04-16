<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    public function equipmentDetails(): HasMany
    {
        return $this->hasMany(AssetEquipmentDetail::class);
    }

    public function officeDeviceDetails(): HasMany
    {
        return $this->hasMany(AssetOfficeDeviceDetail::class);
    }

    public function softwareDetails(): HasMany
    {
        return $this->hasMany(AssetSoftwareDetail::class, 'developer_country_id');
    }
}
