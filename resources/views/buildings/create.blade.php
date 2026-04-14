@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Добавить корпус</h1>
        <a href="{{ route('buildings.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('buildings.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Название корпуса</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn">Сохранить</button>
    </form>
@endsection
