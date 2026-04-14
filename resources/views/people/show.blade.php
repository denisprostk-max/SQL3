@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>{{ $person->full_name }}</h1>
        <div class="actions">
            <a href="{{ route('people.index') }}" class="btn btn-secondary">Назад</a>
            <a href="{{ route('people.edit', $person) }}" class="btn">Редактировать</a>
        </div>
    </div>

    <table>
        <tr>
            <th>ФИО</th>
            <td>{{ $person->full_name }}</td>
        </tr>
        <tr>
            <th>Должность</th>
            <td>{{ $person->position ?: '—' }}</td>
        </tr>
        <tr>
            <th>Телефон</th>
            <td>{{ $person->phone ?: '—' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $person->email ?: '—' }}</td>
        </tr>
    </table>

    <h2 style="margin-top: 30px;">Где назначен материально ответственным</h2>

    @if($person->materialResponsibleEquipments->count())
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Наименование</th>
                <th>Инвентарный номер</th>
            </tr>
            </thead>
            <tbody>
            @foreach($person->materialResponsibleEquipments as $equipment)
                <tr>
                    <td>{{ $equipment->id }}</td>
                    <td>
                        <a href="{{ route('equipments.show', $equipment) }}">
                            {{ $equipment->name }}
                        </a>
                    </td>
                    <td>{{ $equipment->inventory_number }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p class="muted">Пока не назначен ни для одного оборудования.</p>
    @endif
@endsection
