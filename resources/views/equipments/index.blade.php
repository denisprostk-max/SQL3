@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Оборудование</h1>
        <a href="{{ route('equipments.create') }}" class="btn">Добавить оборудование</a>
    </div>

    <form method="GET" action="{{ route('equipments.index') }}" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Поиск по названию, модели, инвентарному или заводскому номеру"
            value="{{ $search }}"
        >
        <button type="submit" class="btn">Найти</button>
        <a href="{{ route('equipments.index') }}" class="btn btn-danger">Сброс</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Фото</th>
            <th>Наименование</th>
            <th>Модель</th>
            <th>Инв. №</th>
            <th>Производитель</th>
            <th>Локация</th>
            <th>Состояние</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($equipments as $equipment)
            <tr>
                <td>{{ $equipment->id }}</td>
                <td>
                    @php $photo = $equipment->photos->firstWhere('is_main', true) ?? $equipment->photos->first(); @endphp
                    @if($photo)
                        <img src="{{ asset('storage/' . $photo->file_path) }}" alt="" width="80" height="80" style="object-fit: cover; border-radius: 8px;">
                    @else
                        <span class="muted">Нет фото</span>
                    @endif
                </td>
                <td>{{ $equipment->name }}</td>
                <td>{{ $equipment->model ?: '—' }}</td>
                <td>{{ $equipment->inventory_number }}</td>
                <td>{{ $equipment->manufacturer?->name ?: '—' }}</td>
                <td>{{ $equipment->location?->title ?: '—' }}</td>
                <td>{{ $equipment->technicalState?->name ?: '—' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('equipments.show', $equipment) }}" class="btn">Открыть</a>
                        <a href="{{ route('equipments.edit', $equipment) }}" class="btn">Изменить</a>

                        <form action="{{ route('equipments.destroy', $equipment) }}" method="POST" onsubmit="return confirm('Удалить запись?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Записей пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $equipments->links() }}
    </div>
@endsection
