@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Редактировать сотрудника</h1>
        <a href="{{ route('people.show', $person) }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('people.update', $person) }}" method="POST">
        @csrf
        @method('PUT')
        @include('people._form')
        <button type="submit" class="btn">Обновить</button>
    </form>
@endsection
