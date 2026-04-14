@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Редактировать кабинет</h1>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('rooms.update', $room) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="building_id">Корпус</label>
            <select id="building_id" name="building_id">
                <option value="">-- выбрать --</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}"
                        @selected(old('building_id', $room->building_id) == $building->id)>
                        {{ $building->name }}
                    </option>
                @endforeach
            </select>
            @error('building_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="name">Кабинет</label>
            <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn">Обновить</button>
    </form>
@endsection
