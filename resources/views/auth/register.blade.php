<x-guest-layout>
    <x-slot name="title">Регистрация</x-slot>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   placeholder="Введите имя"
                   class="form-control @error('name') is-invalid @enderror">
            <div class="form-text">Минимум 4 символа, только буквы</div>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   placeholder="Введите email"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input id="password" type="password" name="password" required
                   autocomplete="new-password"
                   placeholder="Введите пароль"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Подтвердите пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Повторите пароль"
                   class="form-control">
        </div>

        <div class="text-center mb-4">
            <button type="submit" class="btn btn-primary cta-btn px-4">
                Зарегистрироваться
            </button>
        </div>

        <p class="text-center mb-0 small text-muted">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="text-decoration-none">Войти</a>
        </p>
    </form>
</x-guest-layout>