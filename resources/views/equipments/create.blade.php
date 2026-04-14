@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Добавить оборудование</h1>
        <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('equipments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('equipments._form')
        <button type="submit" class="btn">Сохранить</button>
    </form>
@endsection
