@php
    $selectedType = old('type', $asset->type ?? 'equipment');

    $equipmentDetails = $asset->equipmentDetails ?? null;
    $softwareDetails = $asset->softwareDetails ?? null;
    $officeDetails = $asset->officeDeviceDetails ?? null;
@endphp

<div class="form-group" style="text-align:center; margin-bottom:28px;">
    <label style="display:block; margin-bottom:12px;">Тип *</label>

    <div class="type-switch" style="justify-content:center;">
        @foreach(\App\Models\Asset::TYPES as $key => $label)
            <label class="{{ $selectedType === $key ? 'active' : '' }}">
                <input type="radio" name="type" value="{{ $key }}" {{ $selectedType === $key ? 'checked' : '' }}>
                {{ $label }}
            </label>
        @endforeach
    </div>

    @error('type') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="grid">
    <div class="form-group">
        <label for="name">Наименование *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $asset->name ?? '') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="manufacturer_id">Производитель</label>
        <select id="manufacturer_id" name="manufacturer_id">
            <option value="">-- выбрать --</option>
            @foreach($manufacturers as $manufacturer)
                <option value="{{ $manufacturer->id }}" @selected(old('manufacturer_id', $asset->manufacturer_id ?? '') == $manufacturer->id)>
                    {{ $manufacturer->name }}
                </option>
            @endforeach
        </select>
        @error('manufacturer_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="inventory_number">Инвентарный номер *</label>
        <input type="text" id="inventory_number" name="inventory_number" value="{{ old('inventory_number', $asset->inventory_number ?? '') }}">
        @error('inventory_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="purchase_price">Стоимость</label>
        <input type="number" step="0.01" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $asset->purchase_price ?? '') }}">
        @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="purchase_date">Дата приобретения</label>
        <input type="date" id="purchase_date" name="purchase_date"
               value="{{ old('purchase_date', isset($asset) && $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '') }}">
        @error('purchase_date') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="certification">Сертификация</label>
        <input type="text" id="certification" name="certification" value="{{ old('certification', $asset->certification ?? '') }}">
        @error('certification') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="responsible_person">Ответственное лицо</label>
        <input type="text" id="responsible_person" name="responsible_person" value="{{ old('responsible_person', $asset->responsible_person ?? '') }}">
        @error('responsible_person') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="material_responsible_person_id">Материально ответственное лицо</label>
        <select id="material_responsible_person_id" name="material_responsible_person_id">
            <option value="">-- выбрать --</option>
            @foreach($persons as $person)
                <option value="{{ $person->id }}" @selected(old('material_responsible_person_id', $asset->material_responsible_person_id ?? '') == $person->id)>
                    {{ $person->full_name }}
                </option>
            @endforeach
        </select>
        @error('material_responsible_person_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="building_filter">Корпус</label>
        <select id="building_filter">
            <option value="">-- выбрать корпус --</option>
            @foreach($buildings as $building)
                <option value="{{ $building->id }}">{{ $building->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="room_id">Кабинет</label>
        <select id="room_id" name="room_id">
            <option value="">-- выбрать кабинет --</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}"
                        data-building-id="{{ $room->building_id }}"
                    @selected(old('room_id', $asset->room_id ?? '') == $room->id)>
                    {{ $room->building?->name }} — {{ $room->name }}
                </option>
            @endforeach
        </select>
        @error('room_id') <div class="error">{{ $message }}</div> @enderror

        <div style="margin-top: 8px;">
            <a href="{{ route('rooms.create') }}" class="btn btn-secondary">Добавить кабинет</a>
        </div>
    </div>
</div>

<div id="type-fields-equipment" class="type-fields">
    <h3>Детали оборудования</h3>
    <div class="grid">
        <div class="form-group">
            <label for="equipment_model">Модель / марка</label>
            <input type="text" id="equipment_model" name="equipment_model" value="{{ old('equipment_model', $equipmentDetails->model ?? '') }}">
        </div>

        <div class="form-group">
            <label for="equipment_serial_number">Заводской номер</label>
            <input type="text" id="equipment_serial_number" name="equipment_serial_number" value="{{ old('equipment_serial_number', $equipmentDetails->serial_number ?? '') }}">
        </div>

        <div class="form-group">
            <label for="equipment_country_id">Страна производитель</label>
            <input type="text"
                   id="equipment_country"
                   name="equipment_country"
                   value="{{ old('equipment_country', $equipmentDetails->country ?? '') }}">
        </div>

        <div class="form-group">
            <label for="equipment_nr_info">Н.р. (ИРН, конкурсы, контакты)</label>
            <input type="text" id="equipment_nr_info" name="equipment_nr_info" value="{{ old('equipment_nr_info', $equipmentDetails->nr_info ?? '') }}">
        </div>
    </div>

    <div class="form-group">
        <label for="equipment_specification">Характеристика</label>
        <textarea id="equipment_specification" name="equipment_specification">{{ old('equipment_specification', $equipmentDetails->specification ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="equipment_purpose">Назначение оборудования</label>
        <textarea id="equipment_purpose" name="equipment_purpose">{{ old('equipment_purpose', $equipmentDetails->purpose ?? '') }}</textarea>
    </div>
</div>

<div id="type-fields-software" class="type-fields">
    <h3>Детали ПО</h3>
    <div class="grid">
        <div class="form-group">
            <label for="software_version">Версия</label>
            <input type="text" id="software_version" name="software_version" value="{{ old('software_version', $softwareDetails->version ?? '') }}">
        </div>

        <div class="form-group">
            <label for="software_operating_system">Операционная система</label>
            <input type="text" id="software_operating_system" name="software_operating_system" value="{{ old('software_operating_system', $softwareDetails->operating_system ?? '') }}">
        </div>

        <div class="form-group">
            <label for="software_developer_country">Страна разработчик</label>
            <input
                type="text"
                id="software_developer_country"
                name="software_developer_country"
                value="{{ old('software_developer_country', $softwareDetails->developer_country ?? '') }}"
            >
        </div>

        <div class="form-group">
            <label for="software_license_expiry_date">Срок действия</label>
            <input type="date" id="software_license_expiry_date" name="software_license_expiry_date"
                   value="{{ old('software_license_expiry_date', isset($softwareDetails) && $softwareDetails?->license_expiry_date ? $softwareDetails->license_expiry_date->format('Y-m-d') : '') }}">
        </div>

        <div class="form-group">
            <label for="software_nr_info">Н.р. (ИРН, конкурсы, контакты)</label>
            <input type="text" id="software_nr_info" name="software_nr_info" value="{{ old('software_nr_info', $softwareDetails->nr_info ?? '') }}">
        </div>
    </div>

    <div class="form-group">
        <label for="software_specification">Характеристика / операционная система</label>
        <textarea id="software_specification" name="software_specification">{{ old('software_specification', $softwareDetails->software_specification ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="software_purpose">Назначение ПО</label>
        <textarea id="software_purpose" name="software_purpose">{{ old('software_purpose', $softwareDetails->purpose ?? '') }}</textarea>
    </div>
</div>

<div id="type-fields-office_device" class="type-fields">
    <h3>Детали оргтехники</h3>
    <div class="grid">
        <div class="form-group">
            <label for="office_model">Модель / марка</label>
            <input type="text" id="office_model" name="office_model" value="{{ old('office_model', $officeDetails->model ?? '') }}">
        </div>

        <div class="form-group">
            <label for="office_serial_number">Заводской номер</label>
            <input type="text" id="office_serial_number" name="office_serial_number" value="{{ old('office_serial_number', $officeDetails->serial_number ?? '') }}">
        </div>

        <div class="form-group">
            <label for="office_country">Страна производитель</label>
            <input
                type="text"
                id="office_country"
                name="office_country"
                value="{{ old('office_country', $officeDetails->country ?? '') }}"
            >
        </div>

        <div class="form-group">
            <label for="office_nr_info">Н.р. (ИРН, конкурсы, контакты)</label>
            <input type="text" id="office_nr_info" name="office_nr_info" value="{{ old('office_nr_info', $officeDetails->nr_info ?? '') }}">
        </div>
    </div>

    <div class="form-group">
        <label for="office_specification">Характеристика</label>
        <textarea id="office_specification" name="office_specification">{{ old('office_specification', $officeDetails->specification ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="office_purpose">Назначение</label>
        <textarea id="office_purpose" name="office_purpose">{{ old('office_purpose', $officeDetails->purpose ?? '') }}</textarea>
    </div>
</div>

<div id="photo-block" class="type-fields">
    <div class="form-group">
        <label for="photos">Фото</label>
        <input type="file" id="photos" name="photos[]" multiple>
        @error('photos.*') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label for="notes">Примечание / техническое состояние</label>
    <textarea id="notes" name="notes">{{ old('notes', $asset->notes ?? '') }}</textarea>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInputs = document.querySelectorAll('.type-switch input[name="type"]');
            const sections = {
                equipment: document.getElementById('type-fields-equipment'),
                software: document.getElementById('type-fields-software'),
                office_device: document.getElementById('type-fields-office_device'),
            };
            const photoBlock = document.getElementById('photo-block');

            function updateTypeSections() {
                let selected = 'equipment';

                typeInputs.forEach(input => {
                    if (input.checked) selected = input.value;
                });

                Object.values(sections).forEach(section => {
                    if (section) section.classList.remove('active');
                });

                if (sections[selected]) {
                    sections[selected].classList.add('active');
                }

                if (selected === 'software') {
                    photoBlock.classList.remove('active');
                } else {
                    photoBlock.classList.add('active');
                }

                document.querySelectorAll('.type-switch label').forEach(label => {
                    label.classList.remove('active');
                });

                typeInputs.forEach(input => {
                    if (input.checked) {
                        input.closest('label').classList.add('active');
                    }
                });
            }

            const buildingSelect = document.getElementById('building_filter');
            const roomSelect = document.getElementById('room_id');

            function filterRooms() {
                const buildingId = buildingSelect.value;

                Array.from(roomSelect.options).forEach((option, index) => {
                    if (index === 0) {
                        option.hidden = false;
                        return;
                    }

                    const optionBuildingId = option.dataset.buildingId;
                    option.hidden = buildingId && optionBuildingId !== buildingId;
                });

                if (buildingId) {
                    const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                    if (selectedOption && selectedOption.dataset.buildingId !== buildingId) {
                        roomSelect.value = '';
                    }
                }
            }

            const selectedRoom = roomSelect.options[roomSelect.selectedIndex];
            if (selectedRoom && selectedRoom.dataset.buildingId) {
                buildingSelect.value = selectedRoom.dataset.buildingId;
            }

            typeInputs.forEach(input => {
                input.addEventListener('change', updateTypeSections);
            });

            buildingSelect.addEventListener('change', filterRooms);

            filterRooms();
            updateTypeSections();
        });
    </script>
@endpush
