@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Редактировать оборудование</h1>
        <a href="{{ route('equipments.show', $equipment) }}" class="btn btn-secondary">Назад</a>
    </div>

    <form action="{{ route('equipments.update', $equipment) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('equipments._form')
        <button type="submit" class="btn">Обновить</button>
    </form>

    @if($equipment->photos->count())
        <h3 style="margin-top: 30px;">Текущие фото</h3>
        <div class="photo-grid">
            @foreach($equipment->photos as $photo)
                <div>
                    <img src="{{ asset('storage/' . $photo->file_path) }}" alt="">
                    @if($photo->is_main)
                        <div class="muted">Главное фото</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
@endsection
