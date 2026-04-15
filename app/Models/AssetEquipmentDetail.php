<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetEquipmentDetail extends Model
{
    protected $fillable = [
        'asset_id',
        'model',
        'specification',
        'purpose',
        'serial_number',
        'country',
        'nr_info',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
