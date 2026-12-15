<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TaskFlow — рекламная страница приложения для ведения списка дел и хранения задач.">
    <title>TaskFlow — организуйте работу команды</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body class="bg-light">

@include('partials.navbar')

<main>
<section class="d-flex flex-wrap align-items-center justify-content-center gap-5 py-5 bg-white">
    <article style="flex: 1 1 400px; max-width: 500px;">
        <h1 class="fw-bold">Хватит забывать о делах</h1>
        <p class="lead text-muted">TaskFlow — список задач, который всегда под рукой.
           Приоритеты, сроки, категории и фото-вложения.</p>
        @auth
            <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-lg">К моим задачам</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Войти</a>
        @endauth
    </article>

    <div style="flex: 1 1 300px; max-width: 300px;">
    <img src="{{ asset('images/img.jpg') }}"
         class="img-fluid rounded shadow-lg"
         alt="Интерфейс TaskFlow — список задач с фильтрами и статистикой"
         loading="lazy"
         style="border: 1px solid var(--border);">
</div>
</section>

<section class="py-5">
    <div class="container d-flex flex-wrap justify-content-center gap-4">
        @foreach([
            ['bi-lightning-charge', 'Скорость', 'Задача создаётся за 10 секунд'],
            ['bi-funnel', 'Фильтры', 'Находите нужное по статусу и категории'],
            ['bi-images', 'Вложения', 'Прикрепляйте фото к задачам'],
            ['bi-shield-lock', 'Приватность', 'Задачи видите только вы'],
        ] as [$icon, $title, $text])
            <article class="card border-0 shadow-sm text-center p-4" style="flex: 1 1 220px; max-width: 280px;">
                <i class="bi {{ $icon }} display-4 text-primary"></i>
                <h5 class="mt-2">{{ $title }}</h5>
                <p class="text-muted small mb-0">{{ $text }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="bg-primary text-white py-5 text-center">
    <h2 class="mb-4">Начните планировать сегодня</h2>
    @auth
        <a href="{{ route('tasks.create') }}" class="btn btn-light btn-lg">Создать задачу</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-light btn-lg">Войти</a>
    @endauth
</section>
</main>

<div class="flex-grow-1"></div>

<footer class="bg-primary text-white text-center py-3">
    <small>© 2026 TaskFlow</small>
</footer>

{{-- Bootstrap JS — ОБЯЗАТЕЛЬНО для работы дропдауна и бургера --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>