<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Asset extends Model implements HasMedia
{

    use InteractsWithMedia;
    public const TYPES = [
        'equipment' => 'Оборудование',
        'software' => 'ПО',
        'office_device' => 'Орг. техника',
    ];

    protected $fillable = [
        'type',
        'name',
        'manufacturer_id',
        'responsible_person',
        'material_responsible_person_id',
        'room_id',
        'inventory_number',
        'purchase_price',
        'purchase_date',
        'certification',
        'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
    ];

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function materialResponsiblePerson(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'material_responsible_person_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function equipmentDetails(): HasOne
    {
        return $this->hasOne(AssetEquipmentDetail::class);
    }

    public function softwareDetails(): HasOne
    {
        return $this->hasOne(AssetSoftwareDetail::class);
    }

    public function officeDeviceDetails(): HasOne
    {
        return $this->hasOne(AssetOfficeDeviceDetail::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(AssetPhoto::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photos')
            ->useDisk('public');
    }
}
