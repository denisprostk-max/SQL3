<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Equipment;
use App\Models\Manufacturer;
use App\Models\Person;
use App\Models\Room;
use App\Models\TechnicalState;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $equipments = Equipment::with([
            'manufacturer',
            'materialResponsiblePerson',
            'room.building',
            'technicalState',
            'photos',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('inventory_number', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('responsible_person', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('equipments.index', compact('equipments', 'search'));
    }

    public function create(): View
    {
        return view('equipments.create', [
            'manufacturers' => Manufacturer::orderBy('name')->get(),
            'persons' => Person::orderBy('full_name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'rooms' => Room::with('building')->orderBy('name')->get(),
            'technicalStates' => TechnicalState::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'specification' => ['nullable', 'string'],
            'purpose' => ['nullable', 'string'],
            'manufacturer_id' => ['nullable', 'exists:manufacturers,id'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'material_responsible_person_id' => ['nullable', 'exists:people,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'technical_state_id' => ['nullable', 'exists:technical_states,id'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'inventory_number' => ['required', 'string', 'max:255', 'unique:equipments,inventory_number'],
            'purchase_price' => ['nullable', 'numeric'],
            'purchase_date' => ['nullable', 'date'],
            'certification' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $equipment = Equipment::create($validated);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('equipments', 'public');

                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        $asset
                            ->addMedia($photo)
                            ->toMediaCollection('photos');
                    }
                }
            }
        }

        return redirect()->route('equipments.index')
            ->with('success', 'Оборудование успешно добавлено.');
    }

    public function show(Equipment $equipment): View
    {
        $equipment->load([
            'manufacturer',
            'materialResponsiblePerson',
            'room.building',
            'technicalState',
            'photos',
        ]);

        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipments.edit', [
            'equipment' => $equipment,
            'manufacturers' => Manufacturer::orderBy('name')->get(),
            'persons' => Person::orderBy('full_name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'rooms' => Room::with('building')->orderBy('name')->get(),
            'technicalStates' => TechnicalState::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'specification' => ['nullable', 'string'],
            'purpose' => ['nullable', 'string'],
            'manufacturer_id' => ['nullable', 'exists:manufacturers,id'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'material_responsible_person_id' => ['nullable', 'exists:people,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'technical_state_id' => ['nullable', 'exists:technical_states,id'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'inventory_number' => ['required', 'string', 'max:255', 'unique:equipments,inventory_number,' . $equipment->id],
            'purchase_price' => ['nullable', 'numeric'],
            'purchase_date' => ['nullable', 'date'],
            'certification' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $equipment->update($validated);

        if ($request->hasFile('photos')) {
            $hasMain = $equipment->photos()->where('is_main', true)->exists();

            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('equipments', 'public');

                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        $asset
                            ->addMedia($photo)
                            ->toMediaCollection('photos');
                    }
                }
            }
        }

        return redirect()->route('equipments.show', $equipment)
            ->with('success', 'Оборудование успешно обновлено.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()->route('equipments.index')
            ->with('success', 'Оборудование удалено.');
    }
}
