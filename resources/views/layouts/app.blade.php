<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO (ПК 9.9) --}}
    <meta name="description" content="TaskFlow — веб-приложение для ведения списка дел и хранения задач. Приоритеты, сроки, категории, поиск.">
    <meta name="keywords" content="список дел, задачи, планировщик, todo, управление задачами, TaskFlow">
    <meta name="robots" content="index, follow">
    <meta name="author" content="TaskFlow">

    {{-- Open Graph --}}
    <meta property="og:title" content="TaskFlow — список дел">
    <meta property="og:description" content="Организуйте работу: задачи, приоритеты, сроки, фото-вложения.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">

    <title>TaskFlow — @yield('title', 'Список дел')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="{{ asset('js/theme.js') }}"></script>

    @yield('head')

    {{-- Яндекс.Метрика (задание №13) --}}
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j] === t) return k;}
        e=r.createElement('script');e.async=1;e.src=t;r.parentNode.insertBefore(e,t)
        })(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');
        ym(00000000, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true
        });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/00000000" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    {{-- /Яндекс.Метрика --}}

    {{-- Google Analytics (задание №13) --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXXXX');
    </script>
    {{-- /Google Analytics --}}
</head>
<<body class="d-flex flex-column min-vh-100">>

@include('partials.navbar')

<main class="container py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    @endif

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> Профиль обновлён!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('status') === 'avatar-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> Аватарка обновлена!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('status') === 'avatar-removed')
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle-fill"></i> Аватарка удалена.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle-fill"></i> Ошибки в форме:</h6>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-primary text-white text-center py-3">
    <div class="container">
        <small>© 2026 TaskFlow</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>
</html>