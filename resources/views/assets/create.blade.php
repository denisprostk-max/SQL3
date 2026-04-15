@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Добавить запись</h1>
        <a href="{{ route('assets.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('assets._form')
        <button type="submit" class="btn">Сохранить</button>
    </form>
@endsection
