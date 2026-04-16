@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Материальная база</h1>
        <a href="{{ route('assets.create') }}" class="btn">Добавить запись</a>
    </div>

    <form method="GET" action="{{ route('assets.index') }}" class="search-form">
        <input type="text" name="search" value="{{ $search }}" placeholder="Поиск">
        <select name="type" style="max-width:220px;">
            <option value="">Все типы</option>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Найти</button>
        <a href="{{ route('assets.index') }}" class="btn btn-danger">Сброс</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Тип</th>
            <th>Наименование</th>
            <th>Инв. №</th>
            <th>Ответственный</th>
            <th>Кабинет</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($assets as $asset)
            <tr>
                <td>{{ $asset->id }}</td>
                <td>{{ \App\Models\Asset::TYPES[$asset->type] ?? $asset->type }}</td>
                <td>{{ $asset->name }}</td>
                <td>{{ $asset->inventory_number }}</td>
                <td>{{ $asset->responsible_person ?: '—' }}</td>
                <td>
                    {{ $asset->room?->building?->name ?: '—' }}
                    {{ $asset->room?->name ? ', каб. ' . $asset->room->name : '' }}
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('assets.show', $asset) }}" class="btn">Открыть</a>
                        <a href="{{ route('assets.edit', $asset) }}" class="btn">Изменить</a>
                        <form action="{{ route('assets.destroy', $asset) }}" method="POST" onsubmit="return confirm('Удалить запись?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Записей пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        @if ($assets->hasPages())
            <div class="custom-pagination">
                @if ($assets->onFirstPage())
                    <span class="page-link disabled">←</span>
                @else
                    <a class="page-link" href="{{ $assets->previousPageUrl() }}">←</a>
                @endif

                @foreach ($assets->getUrlRange(1, $assets->lastPage()) as $page => $url)
                    @if ($page == $assets->currentPage())
                        <span class="page-link active">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($assets->hasMorePages())
                    <a class="page-link" href="{{ $assets->nextPageUrl() }}">→</a>
                @else
                    <span class="page-link disabled">→</span>
                @endif
            </div>
        @endif
    </div>
@endsection
