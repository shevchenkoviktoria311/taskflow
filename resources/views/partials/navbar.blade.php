<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-check2-square"></i> TaskFlow
        </a>

        {{-- Ссылка "О проекте" сразу после логотипа --}}
        <a class="navbar-brand d-inline-flex align-items-center ms-3" href="{{ route('promo') }}">
            <i class="bi bi-lightbulb me-1"></i> О проекте
        </a>

        {{-- Бургер для мобильных --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown" role="button">
                            <img src="{{ Auth::user()->avatar_url }}"
                                 alt="Аватар {{ Auth::user()->name }}" loading="lazy"
                                 class="rounded-circle border border-2 border-white"
                                 style="width:32px;height:32px;object-fit:cover;">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('tasks.index') }}">
                                <i class="bi bi-list-task"></i> Мои задачи
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Профиль
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">
                                        <i class="bi bi-box-arrow-right"></i> Выйти
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
               @else
    <li class="nav-item">
        <a class="btn btn-outline-light btn-sm cta-btn ms-lg-2" href="{{ route('login') }}">
           Войти
        </a>
    </li>
@endauth
            </ul>
        </div>
    </div>
</nav>