<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Manufacturer;
use App\Models\Person;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $type = $request->string('type')->toString();

        $assets = Asset::with([
            'manufacturer',
            'materialResponsiblePerson',
            'room.building',
            'equipmentDetails',
            'softwareDetails',
            'officeDeviceDetails',
            'photos',
        ])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('inventory_number', 'like', "%{$search}%")
                        ->orWhere('responsible_person', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('assets.index', [
            'assets' => $assets,
            'types' => Asset::TYPES,
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('assets.create', [
            'asset' => new Asset(),
            'manufacturers' => Manufacturer::orderBy('name')->get(),
            'persons' => Person::orderBy('full_name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'rooms' => Room::with('building')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        DB::transaction(function () use ($request, $validated) {
            $asset = Asset::create([
                'type' => $validated['type'],
                'name' => $validated['name'],
                'manufacturer_id' => $validated['manufacturer_id'] ?? null,
                'responsible_person' => $validated['responsible_person'] ?? null,
                'material_responsible_person_id' => $validated['material_responsible_person_id'] ?? null,
                'room_id' => $validated['room_id'] ?? null,
                'inventory_number' => $validated['inventory_number'],
                'purchase_price' => $validated['purchase_price'] ?? null,
                'purchase_date' => $validated['purchase_date'] ?? null,
                'certification' => $validated['certification'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($asset->type === 'equipment') {
                $asset->equipmentDetails()->create([
                    'model' => $validated['equipment_model'] ?? null,
                    'specification' => $validated['equipment_specification'] ?? null,
                    'purpose' => $validated['equipment_purpose'] ?? null,
                    'serial_number' => $validated['equipment_serial_number'] ?? null,
                    'country' => $validated['equipment_country'] ?? null,
                    'nr_info' => $validated['equipment_nr_info'] ?? null,
                ]);
            }

            if ($asset->type === 'software') {
                $asset->softwareDetails()->create([
                    'version' => $validated['software_version'] ?? null,
                    'software_specification' => $validated['software_specification'] ?? null,
                    'operating_system' => $validated['software_operating_system'] ?? null,
                    'purpose' => $validated['software_purpose'] ?? null,
                    'developer_country' => $validated['software_developer_country'] ?? null,
                    'nr_info' => $validated['software_nr_info'] ?? null,
                    'license_expiry_date' => $validated['software_license_expiry_date'] ?? null,
                ]);
            }

            if ($asset->type === 'office_device') {
                $asset->officeDeviceDetails()->create([
                    'model' => $validated['office_model'] ?? null,
                    'specification' => $validated['office_specification'] ?? null,
                    'purpose' => $validated['office_purpose'] ?? null,
                    'serial_number' => $validated['office_serial_number'] ?? null,
                    'country_id' => $validated['office_country_id'] ?? null,
                    'nr_info' => $validated['office_nr_info'] ?? null,
                ]);
            }

            if ($request->hasFile('photos') && in_array($asset->type, ['equipment', 'office_device'], true)) {
                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store('assets', 'public');

                    $asset->photos()->create([
                        'file_path' => $path,
                        'file_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'is_main' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('assets.index')
            ->with('success', 'Запись успешно добавлена.');
    }

    public function show(Asset $asset): View
    {
        $asset->load([
            'manufacturer',
            'materialResponsiblePerson',
            'room.building',
            'equipmentDetails.country',
            'softwareDetails.developerCountry',
            'officeDeviceDetails.country',
            'photos',
        ]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset): View
    {
        $asset->load([
            'equipmentDetails',
            'softwareDetails',
            'officeDeviceDetails',
            'photos',
        ]);

        return view('assets.edit', [
            'asset' => $asset,
            'manufacturers' => Manufacturer::orderBy('name')->get(),
            'persons' => Person::orderBy('full_name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'rooms' => Room::with('building')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $this->validateRequest($request, $asset->id);

        DB::transaction(function () use ($request, $validated, $asset) {
            $asset->update([
                'type' => $validated['type'],
                'name' => $validated['name'],
                'manufacturer_id' => $validated['manufacturer_id'] ?? null,
                'responsible_person' => $validated['responsible_person'] ?? null,
                'material_responsible_person_id' => $validated['material_responsible_person_id'] ?? null,
                'room_id' => $validated['room_id'] ?? null,
                'inventory_number' => $validated['inventory_number'],
                'purchase_price' => $validated['purchase_price'] ?? null,
                'purchase_date' => $validated['purchase_date'] ?? null,
                'certification' => $validated['certification'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $asset->equipmentDetails()->delete();
            $asset->softwareDetails()->delete();
            $asset->officeDeviceDetails()->delete();

            if ($asset->type === 'equipment') {
                $asset->equipmentDetails()->create([
                    'model' => $validated['equipment_model'] ?? null,
                    'specification' => $validated['equipment_specification'] ?? null,
                    'purpose' => $validated['equipment_purpose'] ?? null,
                    'serial_number' => $validated['equipment_serial_number'] ?? null,
                    'country_id' => $validated['equipment_country_id'] ?? null,
                    'nr_info' => $validated['equipment_nr_info'] ?? null,
                ]);
            }

            if ($asset->type === 'software') {
                $asset->softwareDetails()->create([
                    'version' => $validated['software_version'] ?? null,
                    'software_specification' => $validated['software_specification'] ?? null,
                    'operating_system' => $validated['software_operating_system'] ?? null,
                    'purpose' => $validated['software_purpose'] ?? null,
                    'developer_country' => $validated['software_developer_country'] ?? null,
                    'nr_info' => $validated['software_nr_info'] ?? null,
                    'license_expiry_date' => $validated['software_license_expiry_date'] ?? null,
                ]);
            }

            if ($asset->type === 'office_device') {
                $asset->officeDeviceDetails()->create([
                    'model' => $validated['office_model'] ?? null,
                    'specification' => $validated['office_specification'] ?? null,
                    'purpose' => $validated['office_purpose'] ?? null,
                    'serial_number' => $validated['office_serial_number'] ?? null,
                    'country_id' => $validated['office_country_id'] ?? null,
                    'nr_info' => $validated['office_nr_info'] ?? null,
                ]);
            }

            if ($request->hasFile('photos') && in_array($asset->type, ['equipment', 'office_device'], true)) {
                $hasMain = $asset->photos()->where('is_main', true)->exists();

                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store('assets', 'public');

                    $asset->photos()->create([
                        'file_path' => $path,
                        'file_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'is_main' => !$hasMain && $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('assets.show', $asset)
            ->with('success', 'Запись успешно обновлена.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success', 'Запись удалена.');
    }

    private function validateRequest(Request $request, ?int $assetId = null): array
    {
        return $request->validate([
            'type' => ['required', 'in:equipment,software,office_device'],
            'name' => ['required', 'string', 'max:255'],
            'manufacturer_id' => ['nullable', 'exists:manufacturers,id'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'material_responsible_person_id' => ['nullable', 'exists:people,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'inventory_number' => ['required', 'string', 'max:255', 'unique:assets,inventory_number,' . $assetId],
            'purchase_price' => ['nullable', 'numeric'],
            'purchase_date' => ['nullable', 'date'],
            'certification' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],

            'equipment_model' => ['nullable', 'string', 'max:255'],
            'equipment_specification' => ['nullable', 'string'],
            'equipment_purpose' => ['nullable', 'string'],
            'equipment_serial_number' => ['nullable', 'string', 'max:255'],
            'equipment_country' => ['nullable', 'string', 'max:255'],
            'equipment_nr_info' => ['nullable', 'string'],

            'software_version' => ['nullable', 'string', 'max:255'],
            'software_specification' => ['nullable', 'string'],
            'software_operating_system' => ['nullable', 'string', 'max:255'],
            'software_purpose' => ['nullable', 'string'],
            'software_developer_country' => ['nullable', 'string', 'max:255'],
            'software_nr_info' => ['nullable', 'string'],
            'software_license_expiry_date' => ['nullable', 'date'],

            'office_model' => ['nullable', 'string', 'max:255'],
            'office_specification' => ['nullable', 'string'],
            'office_purpose' => ['nullable', 'string'],
            'office_serial_number' => ['nullable', 'string', 'max:255'],
            'office_country' => ['nullable', 'string', 'max:255'],
            'office_nr_info' => ['nullable', 'string'],

            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
