@extends('layouts.app')

@section('content')
    <div class="topbar">
        <h1>Главная страница</h1>
    </div>

    <p class="muted" style="margin-bottom: 24px;">
        Выберите нужный раздел системы учёта.
    </p>

    <div class="dashboard-grid">
        <a href="{{ route('equipments.index') }}" class="dashboard-card">
            <div class="dashboard-card__title">Оборудование</div>
            <div class="dashboard-card__count">{{ $equipmentCount }}</div>
            <div class="dashboard-card__desc">
                Учёт оборудования
            </div>
        </a>

        <a href="{{ route('softwares.index') }}" class="dashboard-card">
            <div class="dashboard-card__title">ПО</div>
            <div class="dashboard-card__count">{{ $softwareCount }}</div>
            <div class="dashboard-card__desc">
                Учёт программного обеспечения
            </div>
        </a>

        <a href="{{ route('office-devices.index') }}" class="dashboard-card">
            <div class="dashboard-card__title">Оргтехника</div>
            <div class="dashboard-card__count">{{ $officeDeviceCount }}</div>
            <div class="dashboard-card__desc">
                Учёт офисной техники.
            </div>

        </a>
    </div>
@endsection
