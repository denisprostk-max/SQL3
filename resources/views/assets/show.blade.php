@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>{{ $asset->name }}</h1>

        <div class="actions">
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">Назад</a>
            <a href="{{ route('assets.edit', $asset) }}" class="btn">Редактировать</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Тип</th>
            <td>{{ \App\Models\Asset::TYPES[$asset->type] ?? $asset->type }}</td>
        </tr>
        <tr>
            <th>Наименование</th>
            <td>{{ $asset->name }}</td>
        </tr>
        <tr>
            <th>Инвентарный номер</th>
            <td>{{ $asset->inventory_number }}</td>
        </tr>
        <tr>
            <th>Производитель</th>
            <td>{{ $asset->manufacturer?->name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Ответственное лицо</th>
            <td>{{ $asset->responsible_person ?: '—' }}</td>
        </tr>
        <tr>
            <th>Материально ответственное лицо</th>
            <td>{{ $asset->materialResponsiblePerson?->full_name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Место нахождения</th>
            <td>
                {{ $asset->room?->building?->name ?: '—' }}
                @if($asset->room?->name)
                    , кабинет {{ $asset->room->name }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Стоимость</th>
            <td>{{ $asset->purchase_price ?: '—' }}</td>
        </tr>
        <tr>
            <th>Дата приобретения</th>
            <td>{{ $asset->purchase_date?->format('d.m.Y') ?: '—' }}</td>
        </tr>
        <tr>
            <th>Сертификация</th>
            <td>{{ $asset->certification ?: '—' }}</td>
        </tr>
        <tr>
            <th>Примечание</th>
            <td>{{ $asset->notes ?: '—' }}</td>
        </tr>
    </table>

    @if($asset->type === 'equipment' && $asset->equipmentDetails)
        <h2 style="margin-top: 30px;">Детали оборудования</h2>
        <table>
            <tr>
                <th>Модель / марка</th>
                <td>{{ $asset->equipmentDetails->model ?: '—' }}</td>
            </tr>
            <tr>
                <th>Характеристика</th>
                <td>{{ $asset->equipmentDetails->specification ?: '—' }}</td>
            </tr>
            <tr>
                <th>Назначение</th>
                <td>{{ $asset->equipmentDetails->purpose ?: '—' }}</td>
            </tr>
            <tr>
                <th>Заводской номер</th>
                <td>{{ $asset->equipmentDetails->serial_number ?: '—' }}</td>
            </tr>
            <tr>
                <th>Страна производитель</th>
                <td>{{ $asset->equipmentDetails->country ?: '—' }}</td>
            </tr>
            <tr>
                <th>Н.р. (ИРН, конкурсы, контакты)</th>
                <td>{{ $asset->equipmentDetails->nr_info ?: '—' }}</td>
            </tr>
        </table>
    @endif

    @if($asset->type === 'software' && $asset->softwareDetails)
        <h2 style="margin-top: 30px;">Детали ПО</h2>
        <table>
            <tr>
                <th>Версия</th>
                <td>{{ $asset->softwareDetails->version ?: '—' }}</td>
            </tr>
            <tr>
                <th>Характеристика / ОС</th>
                <td>{{ $asset->softwareDetails->software_specification ?: '—' }}</td>
            </tr>
            <tr>
                <th>Операционная система</th>
                <td>{{ $asset->softwareDetails->operating_system ?: '—' }}</td>
            </tr>
            <tr>
                <th>Назначение ПО</th>
                <td>{{ $asset->softwareDetails->purpose ?: '—' }}</td>
            </tr>
            <tr>
                <th>Страна разработчик</th>
                <td>{{ $asset->softwareDetails->developer_country ?: '—' }}</td>
            </tr>
            <tr>
                <th>Н.р. (ИРН, конкурсы, контакты)</th>
                <td>{{ $asset->softwareDetails->nr_info ?: '—' }}</td>
            </tr>
            <tr>
                <th>Срок действия</th>
                <td>{{ $asset->softwareDetails->license_expiry_date?->format('d.m.Y') ?: '—' }}</td>
            </tr>
        </table>
    @endif

    @if($asset->type === 'office_device' && $asset->officeDeviceDetails)
        <h2 style="margin-top: 30px;">Детали оргтехники</h2>
        <table>
            <tr>
                <th>Модель / марка</th>
                <td>{{ $asset->officeDeviceDetails->model ?: '—' }}</td>
            </tr>
            <tr>
                <th>Характеристика</th>
                <td>{{ $asset->officeDeviceDetails->specification ?: '—' }}</td>
            </tr>
            <tr>
                <th>Назначение</th>
                <td>{{ $asset->officeDeviceDetails->purpose ?: '—' }}</td>
            </tr>
            <tr>
                <th>Заводской номер</th>
                <td>{{ $asset->officeDeviceDetails->serial_number ?: '—' }}</td>
            </tr>
            <tr>
                <th>Страна производитель</th>
                <td>{{ $asset->officeDeviceDetails->country ?: '—' }}</td>
            </tr>
            <tr>
                <th>Н.р. (ИРН, конкурсы, контакты)</th>
                <td>{{ $asset->officeDeviceDetails->nr_info ?: '—' }}</td>
            </tr>
        </table>
    @endif

    @if(in_array($asset->type, ['equipment', 'office_device']) && $asset->photos->count())
        <h2 style="margin-top: 30px;">Фото</h2>

        <div class="photo-grid">
            @foreach($asset->photos as $photo)
                <div>
                    <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->file_name }}">
                    <div class="muted">{{ $photo->file_name }}</div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
