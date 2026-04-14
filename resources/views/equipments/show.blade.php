@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>{{ $equipment->name }}</h1>
        <div class="actions">
            <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Назад</a>
            <a href="{{ route('equipments.edit', $equipment) }}" class="btn">Редактировать</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Наименование</th>
            <td>{{ $equipment->name }}</td>
        </tr>
        <tr>
            <th>Модель / марка</th>
            <td>{{ $equipment->model ?: '—' }}</td>
        </tr>
        <tr>
            <th>Характеристика</th>
            <td>{{ $equipment->specification ?: '—' }}</td>
        </tr>
        <tr>
            <th>Назначение</th>
            <td>{{ $equipment->purpose ?: '—' }}</td>
        </tr>
        <tr>
            <th>Производитель</th>
            <td>{{ $equipment->manufacturer?->name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Ответственное лицо</th>
            <td>{{ $equipment->responsible_person ?: '—' }}</td>
        </tr>
        <tr>
            <th>Материально ответственное лицо</th>
            <td>{{ $equipment->materialResponsiblePerson?->full_name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Место нахождения</th>
            <td>
                {{ $equipment->room?->building?->name ?: '—' }}
                @if($equipment->room?->name)
                    , кабинет {{ $equipment->room->name }}
                @endif
            </td>
        </tr>
            <th>Заводской номер</th>
            <td>{{ $equipment->serial_number ?: '—' }}</td>
        </tr>
        <tr>
            <th>Инвентарный номер</th>
            <td>{{ $equipment->inventory_number }}</td>
        </tr>
        <tr>
            <th>Стоимость</th>
            <td>{{ $equipment->purchase_price ?: '—' }}</td>
        </tr>
        <tr>
            <th>Дата приобретения</th>
            <td>{{ $equipment->purchase_date?->format('d.m.Y') ?: '—' }}</td>
        </tr>
        <tr>
            <th>Сертификация</th>
            <td>{{ $equipment->certification ?: '—' }}</td>
        </tr>
        <tr>
            <th>Техническое состояние</th>
            <td>{{ $equipment->technicalState?->name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Примечание</th>
            <td>{{ $equipment->notes ?: '—' }}</td>
        </tr>
    </table>

    <h2 style="margin-top: 30px;">Фото оборудования</h2>

    @if($equipment->photos->count())
        <div class="photo-grid">
            @foreach($equipment->photos as $photo)
                <div>
                    <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->file_name }}">
                    <div class="muted">{{ $photo->file_name }}</div>
                </div>
            @endforeach
        </div>
    @else
        <p class="muted">Фото не загружены.</p>
    @endif
@endsection
