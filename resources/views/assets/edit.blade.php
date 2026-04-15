@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Редактировать запись</h1>
        <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('assets._form')
        <button type="submit" class="btn">Обновить</button>
    </form>
@endsection
