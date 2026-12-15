<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Вход в TaskFlow — веб-приложение для ведения списка дел.">
    <title>TaskFlow — @yield('title', 'Вход')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>

{{-- Логотип сверху --}}
<div class="text-center pt-5 pb-3">
    <a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--accent);">
        <h2 class="fw-bold mb-0"><i class="bi bi-check2-square"></i> TaskFlow</h2>
    </a>
</div>

{{-- Карточка с формой --}}
<div class="container" style="max-width: 460px;">
    <div class="card shadow auth-card">
        <div class="card-body p-4">
            {{ $slot }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>