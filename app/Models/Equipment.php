<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model

{
    public const TYPES = [
        'software' => 'ПО',
        'equipment' => 'Оборудование',
        'office' => 'Орг. техника',
    ];

    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'model',
        'specification',
        'purpose',
        'manufacturer_id',
        'responsible_person',
        'material_responsible_person_id',
        'room_id',
        'technical_state_id',
        'serial_number',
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

    public function technicalState(): BelongsTo
    {
        return $this->belongsTo(TechnicalState::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(EquipmentPhoto::class);
    }

    public function mainPhoto(): HasMany
    {
        return $this->hasMany(EquipmentPhoto::class)->where('is_main', true);
    }
}
