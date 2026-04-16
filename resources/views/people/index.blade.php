@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Сотрудники</h1>
        <a href="{{ route('people.create') }}" class="btn">Добавить сотрудника</a>
    </div>

    <form method="GET" action="{{ route('people.index') }}" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Поиск по ФИО, должности, телефону, email"
            value="{{ $search }}"
        >
        <button type="submit" class="btn">Найти</button>
        <a href="{{ route('people.index') }}" class="btn btn-danger">Сброс</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Должность</th>
            <th>Телефон</th>
            <th>Email</th>
            <th>Мат. ответственный за</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($people as $person)
            <tr>
                <td>{{ $person->id }}</td>
                <td>{{ $person->full_name }}</td>
                <td>{{ $person->position ?: '—' }}</td>
                <td>{{ $person->phone ?: '—' }}</td>
                <td>{{ $person->email ?: '—' }}</td>
                <td>{{ $person->materialResponsibleEquipments()->count() }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('people.show', $person) }}" class="btn">Открыть </a>
                        <a href="{{ route('people.edit', $person) }}" class="btn">Изменить</a>

                        <form action="{{ route('people.destroy', $person) }}" method="POST" onsubmit="return confirm('Удалить сотрудника?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Сотрудников пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <div style="margin-top:20px;">
            @if ($people->hasPages())
                <div class="custom-pagination">
                    @if ($people->onFirstPage())
                        <span class="page-link disabled">←</span>
                    @else
                        <a class="page-link" href="{{ $people->previousPageUrl() }}">←</a>
                    @endif

                    @foreach ($people->getUrlRange(1, $people->lastPage()) as $page => $url)
                        @if ($page == $people->currentPage())
                            <span class="page-link active">{{ $page }}</span>
                        @else
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($people->hasMorePages())
                        <a class="page-link" href="{{ $people->nextPageUrl() }}">→</a>
                    @else
                        <span class="page-link disabled">→</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
