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

                {{-- Назад --}}
                @if ($assets->onFirstPage())
                    <span class="page-link disabled">←</span>
                @else
                    <a class="page-link" href="{{ $assets->previousPageUrl() }}">←</a>
                @endif

                {{-- Первая страница --}}
                <a class="page-link {{ $assets->currentPage() == 1 ? 'active' : '' }}"
                   href="{{ $assets->url(1) }}">1</a>

                {{-- ... если далеко --}}
                @if ($assets->currentPage() > 4)
                    <span class="page-link disabled">...</span>
                @endif

                {{-- Окно вокруг текущей --}}
                @for ($i = max(2, $assets->currentPage() - 2); $i <= min($assets->lastPage() - 1, $assets->currentPage() + 2); $i++)
                    <a class="page-link {{ $assets->currentPage() == $i ? 'active' : '' }}"
                       href="{{ $assets->url($i) }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- ... если далеко --}}
                @if ($assets->currentPage() < $assets->lastPage() - 3)
                    <span class="page-link disabled">...</span>
                @endif

                {{-- Последняя страница --}}
                @if ($assets->lastPage() > 1)
                    <a class="page-link {{ $assets->currentPage() == $assets->lastPage() ? 'active' : '' }}"
                       href="{{ $assets->url($assets->lastPage()) }}">
                        {{ $assets->lastPage() }}
                    </a>
                @endif

                {{-- Вперёд --}}
                @if ($assets->hasMorePages())
                    <a class="page-link" href="{{ $assets->nextPageUrl() }}">→</a>
                @else
                    <span class="page-link disabled">→</span>
                @endif

            </div>
        @endif
    </div>
@endsection
