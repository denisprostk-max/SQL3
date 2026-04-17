<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* @deprecated **/
class EquipmentPhoto extends Model
{
    protected $fillable = [
        'equipment_id',
        'file_path',
        'file_name',
        'mime_type',
        'is_main',
    ];

    protected $casts = [
        'is_main' => 'boolean',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
