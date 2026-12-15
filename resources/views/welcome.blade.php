<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TaskFlow — бесплатное веб-приложение для ведения списка дел и хранения задач. Приоритеты, сроки, категории, поиск.">
    <meta name="keywords" content="список дел, задачи, планировщик, todo, то-до лист, хранение задач, организация работы, TaskFlow">
    <meta name="robots" content="index, follow">
    <meta name="author" content="TaskFlow">
    <meta property="og:title" content="TaskFlow — ведение списка дел и хранение задач">
    <meta property="og:description" content="Бесплатное веб-приложение для организации работы: задачи, приоритеты, сроки, категории.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <title>TaskFlow — ведение списка дел и хранение задач</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body class="d-flex flex-column min-vh-100">

@include('partials.navbar')

{{-- Hero: CTA зависит от авторизации --}}
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">TaskFlow</h1>
        <p class="lead">Веб-приложение для ведения списка дел и хранения задач</p>
        <p class="fs-5">Организуй работу, ставь приоритеты, отслеживай сроки</p>
        <div class="mt-4">
            @auth
                <a href="{{ route('tasks.index') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-list-task"></i> Перейти к задачам
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                    Войти
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- Преимущества --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-list-check display-4 text-primary"></i>
                        <h3 class="mt-3">Удобно</h3>
                        <p class="text-muted">Создавайте задачи за секунды, назначайте приоритеты и сроки выполнения</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-search display-4 text-success"></i>
                        <h3 class="mt-3">Быстро</h3>
                        <p class="text-muted">Мгновенный поиск и фильтрация по статусу, приоритету и категории</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-shield-check display-4 text-danger"></i>
                        <h3 class="mt-3">Безопасно</h3>
                        <p class="text-muted">Ваши задачи видите только вы. Защита CSRF и хеширование паролей</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Как это работает --}}
<section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4">Как это работает?</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="display-1 text-primary">1</div>
                <h5>Вход</h5>
                <p class="text-muted">Войдите в аккаунт (регистрация — на странице входа)</p>
            </div>
            <div class="col-md-3">
                <div class="display-1 text-primary">2</div>
                <h5>Создайте задачу</h5>
                <p class="text-muted">Укажите название, описание, срок</p>
            </div>
            <div class="col-md-3">
                <div class="display-1 text-primary">3</div>
                <h5>Назначьте приоритет</h5>
                <p class="text-muted">Высокий, средний или низкий</p>
            </div>
            <div class="col-md-3">
                <div class="display-1 text-primary">4</div>
                <h5>Выполните</h5>
                <p class="text-muted">Отметьте задачу как выполненную</p>
            </div>
        </div>
    </div>
</section>

<div class="flex-grow-1"></div>

<footer class="bg-primary text-white text-center py-3">
    <small>© 2026 TaskFlow</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>