@php
    $selectedType = old('type', $equipment->type ?? 'equipment');
@endphp

<div class="form-group" style="text-align: center; margin-bottom: 28px;">
    <label style="display:block; margin-bottom:12px;">Тип</label>

    <div class="type-switch" style="justify-content: center;">
        @foreach(\App\Models\Equipment::TYPES as $key => $label)
            <label class="{{ $selectedType === $key ? 'active' : '' }}">
                <input
                    type="radio"
                    name="type"
                    value="{{ $key }}"
                    {{ $selectedType === $key ? 'checked' : '' }}
                >
                {{ $label }}
            </label>
        @endforeach
    </div>

    @error('type')
    <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="grid">
    <div class="form-group">
        <label for="name">Наименование</label>
        <input type="text" id="name" name="name" value="{{ old('name', $equipment->name ?? '') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="model">Модель / марка</label>
        <input type="text" id="model" name="model" value="{{ old('model', $equipment->model ?? '') }}">
        @error('model') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="manufacturer_id">Производитель</label>
        <select id="manufacturer_id" name="manufacturer_id">
            <option value="">-- выбрать --</option>
            @foreach($manufacturers as $manufacturer)
                <option value="{{ $manufacturer->id }}"
                    @selected(old('manufacturer_id', $equipment->manufacturer_id ?? '') == $manufacturer->id)>
                    {{ $manufacturer->name }}
                </option>
            @endforeach
        </select>
        @error('manufacturer_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="serial_number">Заводской номер</label>
        <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number', $equipment->serial_number ?? '') }}">
        @error('serial_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="inventory_number">Инвентарный номер</label>
        <input type="text" id="inventory_number" name="inventory_number" value="{{ old('inventory_number', $equipment->inventory_number ?? '') }}">
        @error('inventory_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="purchase_price">Стоимость</label>
        <input type="number" step="0.01" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $equipment->purchase_price ?? '') }}">
        @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="purchase_date">Дата приобретения</label>
        <input type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', isset($equipment) && $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '') }}">
        @error('purchase_date') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="certification">Сертификация</label>
        <input type="text" id="certification" name="certification" value="{{ old('certification', $equipment->certification ?? '') }}">
        @error('certification') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="responsible_person">Ответственное лицо</label>
        <input type="text" id="responsible_person" name="responsible_person"
               value="{{ old('responsible_person', $equipment->responsible_person ?? '') }}">
        @error('responsible_person') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="material_responsible_person_id">Материально ответственное лицо</label>
        <select id="material_responsible_person_id" name="material_responsible_person_id">
            <option value="">-- выбрать --</option>
            @foreach($persons as $person)
                <option value="{{ $person->id }}"
                    @selected(old('material_responsible_person_id', $equipment->material_responsible_person_id ?? '') == $person->id)>
                    {{ $person->full_name }}
                </option>
            @endforeach
        </select>
        @error('material_responsible_person_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="technical_state_id">Техническое состояние</label>
        <select id="technical_state_id" name="technical_state_id">
            <option value="">-- выбрать --</option>
            @foreach($technicalStates as $state)
                <option value="{{ $state->id }}"
                    @selected(old('technical_state_id', $equipment->technical_state_id ?? '') == $state->id)>
                    {{ $state->name }}
                </option>
            @endforeach
        </select>
        @error('technical_state_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="inventory_number">Конкурс</label>
        <input type="text" id="inventory_number" name="inventory_number" value="{{ old('inventory_number', $equipment->inventory_number ?? '') }}">
        @error('inventory_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="building_filter">Корпус</label>
        <select id="building_filter">
            <option value="">-- выбрать корпус --</option>
            @foreach($buildings as $building)
                <option value="{{ $building->id }}">
                    {{ $building->name }}
                </option>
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
                    @selected(old('room_id', $equipment->room_id ?? '') == $room->id)>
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


<div class="form-group">
    <label for="specification">Характеристика</label>
    <textarea id="specification" name="specification">{{ old('specification', $equipment->specification ?? '') }}</textarea>
    @error('specification') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="purpose">Назначение оборудования</label>
    <textarea id="purpose" name="purpose">{{ old('purpose', $equipment->purpose ?? '') }}</textarea>
    @error('purpose') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="notes">Примечание / техническое состояние</label>
    <textarea id="notes" name="notes">{{ old('notes', $equipment->notes ?? '') }}</textarea>
    @error('notes') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="photos">Фото оборудования</label>
    <input type="file" id="photos" name="photos[]" multiple>
    @error('photos.*') <div class="error">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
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

        buildingSelect.addEventListener('change', filterRooms);
        filterRooms();
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.type-switch input[name="type"]');

        inputs.forEach(input => {
            input.addEventListener('change', () => {
                document.querySelectorAll('.type-switch label')
                    .forEach(label => label.classList.remove('active'));

                input.closest('label').classList.add('active');
            });
        });
    });
</script>
