<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учёт оборудования</title>
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .dashboard-card {
            display: block;
            text-decoration: none;
            color: #222;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,.10);
        }

        .dashboard-card__title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .dashboard-card__count {
            font-size: 40px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .dashboard-card__desc {
            color: #6b7280;
            line-height: 1.5;
        }

        @media (max-width: 900px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f5f5;
            color: #222;
        }

        .container {
            width: 1100px;
            max-width: 95%;
            margin: 30px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        h1, h2, h3 {
            margin-top: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .pagination svg {
            width: 20px;
            height: 20px;
            display: inline;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-secondary {
            background: #6b7280;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 4px;
        }

        .photo-grid {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .photo-grid img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .search-form input {
            flex: 1;
        }

        .muted {
            color: #6b7280;
        }
        .type-switch {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .type-switch label {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #f3f4f6;
            cursor: pointer;
            font-weight: 600;
            user-select: none;
            transition: 0.2s;
        }

        .type-switch input {
            display: none;
        }

        .type-switch label.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .type-fields {
            display: none;
            margin-top: 24px;
        }

        .custom-pagination {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .page-link:hover {
            background: #f3f4f6;
        }

        .page-link.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .page-link.disabled {
            opacity: 0.45;
            cursor: default;
            pointer-events: none;
        }

        .type-fields.active {
            display: block;
        }
    </style>
</head>

@stack('scripts')

<body>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

        <div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="btn">Главная</a>
            <a href="{{ route('assets.index') }}" class="btn">Графы</a>
            <a href="{{ route('rooms.index') }}" class="btn">Кабинеты</a>
            <a href="{{ route('people.index') }}" class="btn">Сотрудники</a>
        </div>

    @yield('content')
</div>
</body>
</html>
