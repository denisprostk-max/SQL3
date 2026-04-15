<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetSoftwareDetail extends Model
{
    protected $fillable = [
        'asset_id',
        'version',
        'software_specification',
        'operating_system',
        'purpose',
        'nr_info',
        'license_expiry_date',
    ];

    protected $casts = [
        'license_expiry_date' => 'date',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function developerCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'developer_country_id');
    }
}
