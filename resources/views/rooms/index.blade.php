@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Кабинеты</h1>
        <a href="{{ route('rooms.create') }}" class="btn">Добавить кабинет</a>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Корпус</th>
            <th>Кабинет</th>
            <th>Описание</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rooms as $room)
            <tr>
                <td>{{ $room->id }}</td>
                <td>{{ $room->building?->name }}</td>
                <td>{{ $room->name }}</td>
                <td>{{ $room->description ?: '—' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('rooms.edit', $room) }}" class="btn">Изменить</a>
                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Удалить кабинет?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Кабинетов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $rooms->links() }}
    </div>
@endsection
