@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Корпуса</h1>
        <a href="{{ route('buildings.create') }}" class="btn">Добавить корпус</a>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Кабинетов</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($buildings as $building)
            <tr>
                <td>{{ $building->id }}</td>
                <td>{{ $building->name }}</td>
                <td>{{ $building->rooms_count }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('buildings.edit', $building) }}" class="btn">Изменить</a>
                        <form action="{{ route('buildings.destroy', $building) }}" method="POST" onsubmit="return confirm('Удалить корпус?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Корпусов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $buildings->links() }}
    </div>
@endsection
