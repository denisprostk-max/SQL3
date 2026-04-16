@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Добавить сотрудника</h1>
        <a href="{{ route('people.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('people.store') }}" method="POST">
        @csrf
        @include('people._form')
        <button type="submit" class="btn">Сохранить</button>
    </form>
@endsection
